<?php
/**
 * Kishola Developer Hub — Shared functions.
 * Kila kitu kinachotumika zaidi ya sehemu moja kiko hapa MOJA TU
 * (response JSON, auth token, file upload) ili kuepuka kurudia code.
 */
require_once __DIR__ . '/config.php';

// ---------------------------------------------------------
// RESPONSES
// ---------------------------------------------------------
function json_out($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function ok($data = [], string $message = 'OK', int $status = 200): void {
    json_out(['success' => true, 'message' => $message, 'data' => $data], $status);
}
function fail(string $message, int $status = 400): void {
    json_out(['success' => false, 'message' => $message, 'data' => null], $status);
}
function body(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function start_app_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;

    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', (string)(SESSION_TTL_MINUTES * 60));
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ---------------------------------------------------------
// AUTH — bearer token (simple, revocable, stored in auth_tokens)
// ---------------------------------------------------------
function bearer_token(): ?string {
    // Chanzo 1: $_SERVER moja kwa moja (kawaida kinatosha kwenye XAMPP/mod_php).
    $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    // Chanzo 2 (fallback): baadhi ya usanidi wa Apache/FastCGI huficha
    // Authorization kutoka $_SERVER — apache_request_headers() bado inaiona.
    if ($hdr === '' && function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        $hdr = $headers['Authorization'] ?? ($headers['authorization'] ?? '');
    }
    return preg_match('/Bearer\s+(\S+)/', $hdr, $m) ? $m[1] : null;
}

function issue_token(int $userId): string {
    $token = bin2hex(random_bytes(32));
    $stmt = db()->prepare(
        'INSERT INTO auth_tokens (user_id, token, expires_at)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ' . SESSION_TTL_MINUTES . ' MINUTE))'
    );
    $stmt->execute([$userId, $token]);

    start_app_session();
    session_regenerate_id(true);
    $_SESSION['kishola_auth_token'] = $token;
    return $token;
}

/** Mtumiaji aliyeingia, au null. */
function current_user(): ?array {
    $token = bearer_token();
    if (!$token) return null;

    // API authorization is bound to the persisted bearer token; page guards use the PHP session.
    $stmt = db()->prepare(
        'SELECT u.* FROM auth_tokens t JOIN users u ON u.id = t.user_id
         WHERE t.token = ? AND t.expires_at > NOW() AND u.status = "active"'
    );
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user) {
        db()->prepare(
            'UPDATE auth_tokens SET expires_at = DATE_ADD(NOW(), INTERVAL ' . SESSION_TTL_MINUTES . ' MINUTE) WHERE token = ?'
        )->execute([$token]);
    }
    return $user ?: null;
}

/** Simamisha ombi kama hajaingia. */
function require_auth(): array {
    $user = current_user();
    if (!$user) fail('Tafadhali ingia kwanza.', 401);
    return $user;
}

/** Simamisha ombi kama role haiendani (RBAC). */
function require_role(array $roles): array {
    $user = require_auth();
    if (!in_array($user['role'], $roles, true)) fail('Huna ruhusa ya kufanya kitendo hiki.', 403);
    return $user;
}

// ---------------------------------------------------------
// RECOVERY CODE (badala ya email-token password reset)
// ---------------------------------------------------------
function generate_recovery_code(): string {
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // bila 0/O/1/I zenye mkanganyiko
    $part = function () use ($alphabet) {
        $s = '';
        for ($i = 0; $i < 4; $i++) $s .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        return $s;
    };
    return 'KSH-' . $part() . '-' . $part();
}

// ---------------------------------------------------------
// FILE UPLOAD (moja tu inayotumiwa na materials/projects/branding)
// ---------------------------------------------------------
function store_upload(array $file, string $subfolder, array $allowedExt, int $maxSize): string {
    if (($file['error'] ?? 1) !== UPLOAD_ERR_OK) fail('Hitilafu wakati wa kupakia faili.', 422);
    if ($file['size'] > $maxSize) fail('Faili ni kubwa mno. Kiwango cha juu: ' . round($maxSize / 1024 / 1024) . 'MB.', 422);

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        fail('Aina ya faili haikubaliki (.' . $ext . '). Ruhusiwa: ' . implode(', ', $allowedExt), 422);
    }

    $dir = UPLOAD_DIR . $subfolder . '/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $unique = bin2hex(random_bytes(8)) . '_' . preg_replace('/[^A-Za-z0-9_\-.]/', '_', $file['name']);
    if (!move_uploaded_file($file['tmp_name'], $dir . $unique)) {
        fail('Imeshindikana kuhifadhi faili kwenye server.', 500);
    }
    return $unique;
}

// ---------------------------------------------------------
// MISC
// ---------------------------------------------------------
/** Ondoa fields nyeti kabla ya kurudisha safu ya user kwa mteja. */
function public_user(array $user): array {
    unset($user['password_hash'], $user['recovery_code_hash']);
    return $user;
}
