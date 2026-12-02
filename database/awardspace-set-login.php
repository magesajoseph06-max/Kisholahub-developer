<?php
// api/awardspace-set-login.php — run once, then DELETE
require __DIR__ . '/config.php';

$pdo = db();

$fullName = 'Magesa Super Admin';
$username = 'superadmin';
$email    = 'admin@kishola.co.tz';
$password = 'Magesa772##';

// ✅ Use PASSWORD_DEFAULT (bcrypt) — available on every PHP build
$hash = password_hash($password, PASSWORD_DEFAULT);

if ($hash === false) {
    exit("❌ password_hash() failed\n");
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO users
            (full_name, username, email, password_hash, role, status, created_by, password_changed_at)
        VALUES
            (?, ?, ?, ?, 'super_admin', 'active', NULL, NULL)
        ON DUPLICATE KEY UPDATE
            full_name     = VALUES(full_name),
            password_hash = VALUES(password_hash),
            role          = 'super_admin',
            status        = 'active'
    ");
    $stmt->execute([$fullName, $username, $email, $hash]);

    echo "✅ Super admin ready.\n";
    echo "   Username: $username\n";
    echo "   Email:    $email\n";
    echo "   Password: $password\n";
    echo "   Hash:     $hash\n";
    echo "\n⚠️  DELETE this file now: api/awardspace-set-login.php\n";

} catch (PDOException $e) {
    http_response_code(500);
    echo "❌ Seed failed: " . $e->getMessage() . "\n";
}