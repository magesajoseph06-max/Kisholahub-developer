<?php
/** Super admin pekee: kuongeza/kuzuia/kuondoa admins. */

function admins_list(): void {
    require_role(['super_admin']);
    $rows = db()->query(
        'SELECT id, full_name, username, email, phone, role, status, created_at
         FROM users WHERE role IN ("admin","super_admin") ORDER BY created_at DESC'
    )->fetchAll();
    ok($rows);
}

function admins_create(array $b): void {
    $me = require_role(['super_admin']);

    $fullName = trim($b['full_name'] ?? '');
    $username = trim(strtolower($b['username'] ?? ''));
    $email    = trim(strtolower($b['email'] ?? ''));
    $phone    = trim($b['phone'] ?? '');
    $password = $b['password'] ?? '';

    if (!$fullName || !$username || !$email || !$password) fail('Jaza sehemu zote zinazohitajika.', 422);
    if (strlen($password) < 8) fail('Nenosiri liwe na angalau herufi 8.', 422);

    $chk = db()->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
    $chk->execute([$email, $username]);
    if ($chk->fetch()) fail('Barua pepe au jina la mtumiaji tayari limesajiliwa.', 409);

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $recoveryCode = generate_recovery_code();
    $recoveryHash = password_hash($recoveryCode, PASSWORD_BCRYPT);

    $stmt = db()->prepare(
        'INSERT INTO users (full_name, username, email, phone, password_hash, recovery_code_hash, role, created_by)
         VALUES (?, ?, ?, ?, ?, ?, "admin", ?)'
    );
    $stmt->execute([$fullName, $username, $email, $phone, $hash, $recoveryHash, $me['id']]);

    ok(['id' => (int)db()->lastInsertId(), 'recovery_code' => $recoveryCode], 'Admin mpya ameongezwa.', 201);
}

function admins_set_status(int $id, array $b): void {
    require_role(['super_admin']);
    $status = $b['status'] ?? '';
    if (!in_array($status, ['active', 'suspended'], true)) fail('Hali si sahihi.', 422);
    db()->prepare('UPDATE users SET status = ? WHERE id = ? AND role IN ("admin","super_admin")')->execute([$status, $id]);
    ok([], 'Hali ya admin imesasishwa.');
}

function admins_delete(int $id): void {
    $me = require_role(['super_admin']);
    if ($id === (int)$me['id']) fail('Huwezi kujifuta mwenyewe.', 422);
    db()->prepare('DELETE FROM users WHERE id = ? AND role = "admin"')->execute([$id]);
    ok([], 'Admin ameondolewa.');
}
