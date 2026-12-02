<?php
/** Ujumbe wa mawasiliano — LAZIMA umeingia kutuma. */

function messages_create(array $b): void {
    $user = require_auth();
    $text = trim($b['body'] ?? '');
    if (!$text) fail('Andika ujumbe wako.', 422);

    $stmt = db()->prepare('INSERT INTO messages (sender_id, subject, body) VALUES (?, ?, ?)');
    $stmt->execute([$user['id'], trim($b['subject'] ?? '') ?: null, $text]);
    ok([], 'Ujumbe wako umetumwa.', 201);
}

function messages_list(): void {
    require_role(['admin', 'super_admin']);
    $rows = db()->query(
        'SELECT m.*, u.full_name AS sender_name, u.email AS sender_email
         FROM messages m JOIN users u ON u.id = m.sender_id ORDER BY m.created_at DESC'
    )->fetchAll();
    ok($rows);
}
