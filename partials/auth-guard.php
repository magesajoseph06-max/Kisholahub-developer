<?php
require_once __DIR__ . '/../api/functions.php';

function require_page_auth(array $roles = [], string $unauthenticatedRedirect = 'index.php'): void {
    start_app_session();
    $token = $_SESSION['kishola_auth_token'] ?? '';
    if (!is_string($token) || $token === '') {
        header('Location: ' . $unauthenticatedRedirect);
        exit;
    }

    $stmt = db()->prepare(
        'SELECT u.* FROM auth_tokens t JOIN users u ON u.id = t.user_id
         WHERE t.token = ? AND t.expires_at > NOW() AND u.status = "active"'
    );
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        unset($_SESSION['kishola_auth_token']);
        header('Location: ' . $unauthenticatedRedirect);
        exit;
    }

    if ($roles && !in_array($user['role'], $roles, true)) {
        header('Location: index.php');
        exit;
    }

    header('Cache-Control: no-store, private');
    db()->prepare(
        'UPDATE auth_tokens SET expires_at = DATE_ADD(NOW(), INTERVAL ' . SESSION_TTL_MINUTES . ' MINUTE) WHERE token = ?'
    )->execute([$token]);
}
