<?php
/** Public announcements and admin management. */

function announcements_list(): void {
    $rows = db()->query(
        'SELECT id, title, body, published_at
         FROM announcements
         WHERE status = "published"
         ORDER BY published_at DESC, id DESC
         LIMIT 5'
    )->fetchAll();
    ok($rows);
}

function announcements_admin_list(): void {
    require_role(['admin', 'super_admin']);
    $rows = db()->query(
        'SELECT a.id, a.title, a.body, a.status, a.created_at, a.published_at, u.full_name AS author_name
         FROM announcements a
         JOIN users u ON u.id = a.created_by
         ORDER BY a.created_at DESC'
    )->fetchAll();
    ok($rows);
}

function announcements_create(array $b): void {
    $user = require_role(['admin', 'super_admin']);
    $title = trim($b['title'] ?? '');
    $body = trim($b['body'] ?? '');
    $status = $b['status'] ?? 'published';

    if ($title === '' || $body === '') fail('Weka kichwa na maelezo ya tangazo.', 422);
    $titleLength = preg_match_all('/./us', $title, $matches);
    if ($titleLength === false || $titleLength > 180) fail('Kichwa kiwe na hadi herufi 180 tu.', 422);
    if (!in_array($status, ['draft', 'published'], true)) fail('Hali ya tangazo si sahihi.', 422);

    $stmt = db()->prepare(
        'INSERT INTO announcements (title, body, status, created_by, published_at)
         VALUES (?, ?, ?, ?, IF(? = "published", NOW(), NULL))'
    );
    $stmt->execute([$title, $body, $status, $user['id'], $status]);
    ok(['id' => (int)db()->lastInsertId()], 'Tangazo limehifadhiwa.', 201);
}

function announcements_set_status(int $id, array $b): void {
    require_role(['admin', 'super_admin']);
    $status = $b['status'] ?? '';
    if (!in_array($status, ['draft', 'published'], true)) fail('Hali ya tangazo si sahihi.', 422);

    $stmt = db()->prepare(
        'UPDATE announcements
         SET status = ?, published_at = IF(? = "published", COALESCE(published_at, NOW()), NULL)
         WHERE id = ?'
    );
    $stmt->execute([$status, $status, $id]);
    if ($stmt->rowCount() === 0) {
        $check = db()->prepare('SELECT id FROM announcements WHERE id = ?');
        $check->execute([$id]);
        if (!$check->fetch()) fail('Tangazo halijapatikana.', 404);
    }
    ok([], 'Hali ya tangazo imesasishwa.');
}

function announcements_delete(int $id): void {
    require_role(['admin', 'super_admin']);
    $stmt = db()->prepare('DELETE FROM announcements WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) fail('Tangazo halijapatikana.', 404);
    ok([], 'Tangazo limeondolewa.');
}
