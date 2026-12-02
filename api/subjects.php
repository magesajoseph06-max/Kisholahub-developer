<?php
/** Subjects / course codes (e.g. CP224 — Database Systems). */

function subjects_list(): void {
    $rows = db()->query(
        'SELECT s.id, s.code, s.name, s.description,
                (SELECT COUNT(*) FROM materials m WHERE m.subject_id = s.id AND m.status = "published") AS material_count
         FROM subjects s ORDER BY s.code ASC'
    )->fetchAll();
    ok($rows);
}

function subjects_create(array $b): void {
    require_role(['admin', 'super_admin']);
    $code = strtoupper(trim($b['code'] ?? ''));
    $name = trim($b['name'] ?? '');
    $desc = trim($b['description'] ?? '');
    if (!$code || !$name) fail('Weka course code na jina la somo.', 422);

    $chk = db()->prepare('SELECT id FROM subjects WHERE code = ?');
    $chk->execute([$code]);
    if ($chk->fetch()) fail('Course code hii tayari ipo.', 409);

    $stmt = db()->prepare('INSERT INTO subjects (code, name, description) VALUES (?, ?, ?)');
    $stmt->execute([$code, $name, $desc]);
    ok(['id' => (int)db()->lastInsertId()], 'Somo limeongezwa.', 201);
}
