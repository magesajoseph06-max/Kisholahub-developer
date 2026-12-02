<?php
/**
 * Endesha MARA MOJA baada ya database/schema.sql:
 *   php api/seed.php
 */
if (PHP_SAPI !== 'cli') {
    header('Location: ../index.php');
    exit;
}

require_once __DIR__ . '/functions.php';

$fullName = 'Magesa';
$username = 'KISHOLA';
$email    = 'admin@kishola.co.tz';
$phone    = '+255742981358';
$password = 'Magesa772##'; // BADILISHA baada ya kuingia mara ya kwanza

$chk = db()->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
$chk->execute([$email, $username]);
if ($chk->fetch()) {
    echo "Akaunti ya super_admin tayari ipo ({$email}). Hakuna kilichofanyika.\n";
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$recoveryCode = generate_recovery_code();
$recoveryHash = password_hash($recoveryCode, PASSWORD_BCRYPT);

$stmt = db()->prepare(
    'INSERT INTO users (full_name, username, email, phone, password_hash, recovery_code_hash, role)
     VALUES (?, ?, ?, ?, ?, ?, "super_admin")'
);
$stmt->execute([$fullName, $username, $email, $phone, $hash, $recoveryHash]);

echo "Super admin ameundwa:\n";
echo "  Email/Username:  {$email} / {$username}\n";
echo "  Nenosiri:        {$password}\n";
echo "  Recovery code:   {$recoveryCode}   (hifadhi hii — inahitajika kurejesha nenosiri)\n";
