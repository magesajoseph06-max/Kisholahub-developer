<?php
/** Auth: register / login / logout / me / reset-password. */

function auth_register(array $b): void {
    $fullName = trim($b['full_name'] ?? '');
    $username = trim(strtolower($b['username'] ?? ''));
    $email    = trim(strtolower($b['email'] ?? ''));
    $phone    = trim($b['phone'] ?? '');
    $password = $b['password'] ?? '';

    if (!$fullName || !$username || !$email || !$phone || !$password) fail('Jaza sehemu zote zinazohitajika.', 422);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Barua pepe si sahihi.', 422);
    if (strlen($password) < 8) fail('Nenosiri liwe na angalau herufi 8.', 422);

    $chk = db()->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
    $chk->execute([$email, $username]);
    if ($chk->fetch()) fail('Barua pepe au jina la mtumiaji tayari limesajiliwa.', 409);

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $recoveryCode = generate_recovery_code();
    $recoveryHash = password_hash($recoveryCode, PASSWORD_BCRYPT);

    $stmt = db()->prepare(
        'INSERT INTO users (full_name, username, email, phone, password_hash, recovery_code_hash, role)
         VALUES (?, ?, ?, ?, ?, ?, "student")'
    );
    $stmt->execute([$fullName, $username, $email, $phone, $hash, $recoveryHash]);
    $userId = (int)db()->lastInsertId();

    ok([
        'token' => issue_token($userId),
        'user' => find_user($userId),
        'recovery_code' => $recoveryCode, // onyeshwa MARA MOJA tu na frontend
    ], 'Akaunti imefunguliwa.', 201);
}

function auth_login(array $b): void {
    $identifier = trim(strtolower($b['identifier'] ?? ''));
    $password   = $b['password'] ?? '';
    if (!$identifier || !$password) fail('Weka barua pepe/jina la mtumiaji na nenosiri.', 422);

    $attemptKey = hash('sha256', $identifier . "\0" . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $attemptStmt = db()->prepare('SELECT failed_attempts, locked_until, locked_until > NOW() AS is_locked FROM auth_login_attempts WHERE attempt_key = ?');
    $attemptStmt->execute([$attemptKey]);
    $attempt = $attemptStmt->fetch();
    if ($attempt && (int)$attempt['is_locked'] === 1) {
        fail('Umefikia majaribio 3 ya kuingia. Jaribu tena baada ya dakika 15.', 429);
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE (email = ? OR username = ?) AND status = "active"');
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $recordFailure = db()->prepare(
            'INSERT INTO auth_login_attempts (attempt_key, failed_attempts, locked_until)
             VALUES (?, 1, NULL)
             ON DUPLICATE KEY UPDATE
               failed_attempts = IF(locked_until IS NOT NULL AND locked_until <= NOW(), 1, failed_attempts + 1),
               locked_until = IF(failed_attempts >= ' . LOGIN_MAX_ATTEMPTS . ', DATE_ADD(NOW(), INTERVAL ' . LOGIN_LOCKOUT_MINUTES . ' MINUTE), NULL),
               updated_at = NOW()'
        );
        $recordFailure->execute([$attemptKey]);

        $attemptStmt->execute([$attemptKey]);
        $attempt = $attemptStmt->fetch();
        $remaining = max(0, LOGIN_MAX_ATTEMPTS - (int)$attempt['failed_attempts']);
        if ((int)$attempt['is_locked'] === 1) {
            fail('Taarifa za kuingia si sahihi. Umefikia majaribio 3; jaribu tena baada ya dakika 15.', 429);
        }
        fail('Taarifa za kuingia si sahihi. Umebakiwa na majaribio ' . $remaining . '.', 401);
    }

    db()->prepare('DELETE FROM auth_login_attempts WHERE attempt_key = ?')->execute([$attemptKey]);

    ok(['token' => issue_token((int)$user['id']), 'user' => public_user($user)], 'Umeingia.');
}

function auth_reset_password(array $b): void {
    $identifier   = trim(strtolower($b['identifier'] ?? ''));
    $recoveryCode = strtoupper(trim($b['recovery_code'] ?? ''));
    $newPassword  = $b['new_password'] ?? '';

    if (!$identifier || !$recoveryCode || !$newPassword) fail('Jaza barua pepe/username, recovery code na nenosiri jipya.', 422);
    if (strlen($newPassword) < 8) fail('Nenosiri liwe na angalau herufi 8.', 422);

    $stmt = db()->prepare('SELECT * FROM users WHERE (email = ? OR username = ?) AND status = "active"');
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if (!$user) {
        fail('Recovery code si sahihi au haiendani na akaunti hii.', 401);
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $validPersonalCode = $user['recovery_code_hash']
            && password_verify($recoveryCode, $user['recovery_code_hash']);
        $reset = null;
        if (!$validPersonalCode) {
            $resetStmt = $pdo->prepare(
                'SELECT id FROM admin_password_resets
                 WHERE user_id = ? AND code_hash = ? AND used_at IS NULL AND expires_at > NOW()
                 FOR UPDATE'
            );
            $resetStmt->execute([(int)$user['id'], hash('sha256', $recoveryCode)]);
            $reset = $resetStmt->fetch();
            if (!$reset) {
                $pdo->rollBack();
                fail('Recovery code si sahihi au muda wake umeisha.', 401);
            }
        }

        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $newRecoveryCode = generate_recovery_code();
        $newRecoveryHash = password_hash($newRecoveryCode, PASSWORD_BCRYPT);
        $pdo->prepare('UPDATE users SET password_hash = ?, recovery_code_hash = ? WHERE id = ?')
            ->execute([$newHash, $newRecoveryHash, $user['id']]);
        $pdo->prepare('DELETE FROM auth_tokens WHERE user_id = ?')->execute([$user['id']]);
        $pdo->prepare(
            'UPDATE admin_password_resets SET used_at = NOW()
             WHERE user_id = ? AND used_at IS NULL'
        )->execute([$user['id']]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }

    ok(['recovery_code' => $newRecoveryCode], 'Nenosiri limebadilishwa. Hifadhi recovery code mpya.');
}

function auth_me(): void {
    ok(public_user(require_auth()));
}

function auth_logout(): void {
    $token = bearer_token();
    if ($token) db()->prepare('DELETE FROM auth_tokens WHERE token = ?')->execute([$token]);
    start_app_session();
    $sessionToken = $_SESSION['kishola_auth_token'] ?? '';
    if (isset($_SESSION['kishola_auth_token']) && (!$token || hash_equals((string)$sessionToken, $token))) {
        unset($_SESSION['kishola_auth_token']);
        session_regenerate_id(true);
    }
    ok([], 'Umetoka.');
}

function find_user(int $id): array {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return public_user($stmt->fetch());
}
