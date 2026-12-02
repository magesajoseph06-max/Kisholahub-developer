<?php
/** Admin-issued, one-time password recovery codes. */

function account_recovery_users(): void {
    $admin = require_role(['admin', 'super_admin']);
    $stmt = db()->prepare(
        'SELECT id, full_name, username, email, role, status
         FROM users
         WHERE id <> ?
           AND (? = "super_admin" OR role = "student")
         ORDER BY full_name ASC'
    );
    $stmt->execute([(int)$admin['id'], $admin['role']]);
    ok($stmt->fetchAll());
}

function account_recovery_history(): void {
    require_role(['admin', 'super_admin']);
    $rows = db()->query(
        'SELECT r.id, u.full_name AS user_name, u.email AS user_email,
                issuer.full_name AS issued_by_name, r.created_at, r.expires_at, r.used_at,
                CASE
                    WHEN r.used_at IS NOT NULL THEN "used"
                    WHEN r.expires_at <= NOW() THEN "expired"
                    ELSE "active"
                END AS status
         FROM admin_password_resets r
         JOIN users u ON u.id = r.user_id
         LEFT JOIN users issuer ON issuer.id = r.issued_by
         ORDER BY r.created_at DESC
         LIMIT 100'
    )->fetchAll();
    ok($rows);
}

function account_recovery_issue(int $userId): void {
    $admin = require_role(['admin', 'super_admin']);
    if ($userId < 1 || $userId === (int)$admin['id']) fail('Akaunti haijapatikana.', 404);

    $targetStmt = db()->prepare('SELECT id, role, status FROM users WHERE id = ?');
    $targetStmt->execute([$userId]);
    $target = $targetStmt->fetch();
    if (!$target) fail('Akaunti haijapatikana.', 404);
    if ($target['role'] !== 'student' && $admin['role'] !== 'super_admin') {
        fail('Admin anaweza kutoa code kwa akaunti za wanafunzi pekee.', 403);
    }
    if ($target['status'] !== 'active') {
        fail('Akaunti imesimamishwa. Admin mwenye mamlaka ahakiki hali yake kwanza.', 422);
    }

    $code = 'KSH-' . strtoupper(bin2hex(random_bytes(16)));
    $codeHash = hash('sha256', $code);
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare(
            'UPDATE admin_password_resets
             SET used_at = NOW()
             WHERE user_id = ? AND used_at IS NULL'
        )->execute([$userId]);
        $pdo->prepare(
            'INSERT INTO admin_password_resets (user_id, issued_by, code_hash, expires_at)
             VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
        )->execute([$userId, $admin['id'], $codeHash]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }

    ok(['recovery_code' => $code, 'expires_in_minutes' => 30], 'Code ya reset imetolewa. Mpe mtumiaji kupitia njia salama; itaonekana mara moja tu.', 201);
}
