<?php
/** Materials: public search and inline viewing. */

function materials_search(): void {
    $q       = trim($_GET['search'] ?? '');
    $subject = trim($_GET['subject'] ?? '');
    $type    = trim($_GET['type'] ?? '');

    $sql = 'SELECT m.id, m.type, m.title, m.year,
                   (m.answer_file_path IS NOT NULL) AS has_answers,
                   m.created_at, s.code AS subject_code, s.name AS subject_name
            FROM materials m JOIN subjects s ON s.id = m.subject_id
            WHERE m.status = "published"';
    $params = [];

    if ($q !== '') {
        $sql .= ' AND (m.title LIKE ? OR s.code LIKE ? OR s.name LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like);
    }
    if ($subject !== '') { $sql .= ' AND s.code = ?'; $params[] = strtoupper($subject); }
    if ($type !== '')    { $sql .= ' AND m.type = ?'; $params[] = $type; }
    $sql .= ' ORDER BY m.created_at DESC LIMIT 200';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    ok($stmt->fetchAll());
}

function materials_view(int $id, bool $answer = false): void {
    $fileColumn = $answer ? 'answer_file_path' : 'file_path';
    $stmt = db()->prepare("SELECT {$fileColumn} AS file_path FROM materials WHERE id = ? AND status = \"published\"");
    $stmt->execute([$id]);
    $m = $stmt->fetch();
    if (!$m || empty($m['file_path'])) fail($answer ? 'Faili la majibu halipatikani.' : 'Material haipatikani.', 404);

    $path = UPLOAD_DIR . 'materials/' . basename($m['file_path']);
    if (!is_file($path)) fail('Faili halipatikani kwenye server.', 404);

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
    header('Content-Type: ' . $mime);
    header('Content-Disposition: inline; filename="' . basename($m['file_path']) . '"');
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: sandbox; default-src 'none'; style-src 'unsafe-inline'");
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

function materials_upload(): void {
    $user = require_role(['admin', 'super_admin']);

    $subjectId = (int)($_POST['subject_id'] ?? 0);
    $type      = $_POST['type'] ?? '';
    $title     = trim($_POST['title'] ?? '');
    $year      = trim($_POST['year'] ?? '');

    if (!$subjectId || !$title || !in_array($type, ['past_paper','notes','material','assignment'], true)) {
        fail('Jaza somo, aina na kichwa cha material.', 422);
    }
    if (empty($_FILES['file'])) fail('Chagua faili la kupakia.', 422);

    $filePath = store_upload($_FILES['file'], 'materials', MATERIAL_EXT, MAX_MATERIAL_SIZE);
    $answerPath = null;
    if (!empty($_FILES['answer_file']) && $_FILES['answer_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        $answerPath = store_upload($_FILES['answer_file'], 'materials', MATERIAL_EXT, MAX_MATERIAL_SIZE);
    }

    $stmt = db()->prepare(
        'INSERT INTO materials (subject_id, type, title, year, file_path, answer_file_path, uploaded_by, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, "published")'
    );
    $stmt->execute([$subjectId, $type, $title, $year ?: null, $filePath, $answerPath, $user['id']]);

    ok(['id' => (int)db()->lastInsertId()], 'Material imepakiwa na inaonekana kwa umma.', 201);
}

function materials_all_for_admin(): void {
    require_role(['admin', 'super_admin']);
    $rows = db()->query(
        'SELECT m.*, s.code AS subject_code FROM materials m JOIN subjects s ON s.id = m.subject_id ORDER BY m.created_at DESC'
    )->fetchAll();
    ok($rows);
}

function materials_delete(int $id): void {
    require_role(['admin', 'super_admin']);
    db()->prepare('DELETE FROM materials WHERE id = ?')->execute([$id]);
    ok([], 'Material imefutwa.');
}
