<?php
/** Projects: public showcase; auth required to upload; admin approves/rejects. */

function projects_showcase(): void {
    $limit = min((int)($_GET['limit'] ?? 8), 24);
    $stmt = db()->prepare(
        'SELECT p.id, p.name, p.category, p.description, p.technology, p.image_path, p.created_at, u.full_name AS owner_name,
                (SELECT d.live_url
                 FROM deployment_requests d
                 WHERE d.project_id = p.id AND d.status = "deployed" AND d.live_url IS NOT NULL AND d.live_url <> ""
                 ORDER BY d.updated_at DESC, d.id DESC
                 LIMIT 1) AS live_url
         FROM projects p JOIN users u ON u.id = p.owner_id
         WHERE p.status = "approved" ORDER BY p.created_at DESC LIMIT ?'
    );
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    ok($stmt->fetchAll());
}

function projects_mine(): void {
    $user = require_auth();
    $stmt = db()->prepare('SELECT * FROM projects WHERE owner_id = ? ORDER BY created_at DESC');
    $stmt->execute([$user['id']]);
    ok($stmt->fetchAll());
}

function projects_all(): void {
    require_role(['admin', 'super_admin']);
    $rows = db()->query(
        'SELECT p.*, u.full_name AS owner_name, u.email AS owner_email
         FROM projects p JOIN users u ON u.id = p.owner_id ORDER BY p.created_at DESC'
    )->fetchAll();
    ok($rows);
}

function projects_download_file(int $id, string $kind): void {
    require_role(['admin', 'super_admin']);
    $columns = ['zip' => 'zip_path', 'sql' => 'sql_path', 'image' => 'image_path'];
    if (!isset($columns[$kind])) fail('Aina ya faili si sahihi.', 404);

    $stmt = db()->prepare('SELECT ' . $columns[$kind] . ' AS file_path FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    if (!$project || empty($project['file_path'])) fail('Faili la mradi halijapatikana.', 404);

    $filename = basename($project['file_path']);
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowedExtensions = [
        'zip' => ['zip'],
        'sql' => ['sql'],
        'image' => IMAGE_EXT,
    ];
    if ($filename !== $project['file_path'] || !in_array($extension, $allowedExtensions[$kind], true)) {
        fail('Faili la mradi si sahihi.', 404);
    }

    $projectsDir = realpath(UPLOAD_DIR . 'projects');
    $filePath = realpath(UPLOAD_DIR . 'projects/' . $filename);
    if (!$projectsDir || !$filePath || !is_file($filePath)
        || strpos(strtolower($filePath), strtolower($projectsDir . DIRECTORY_SEPARATOR)) !== 0) {
        fail('Faili la mradi halipo kwenye server.', 404);
    }

    $contentTypes = [
        'zip' => 'application/zip',
        'sql' => 'text/plain; charset=utf-8',
        'image' => $extension === 'svg' ? 'image/svg+xml' : 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension),
    ];
    header('Content-Type: ' . $contentTypes[$kind]);
    header('Content-Length: ' . filesize($filePath));
    header('Content-Disposition: attachment; filename="' . addcslashes($filename, "\"\\") . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
    readfile($filePath);
    exit;
}

function projects_create(): void {
    $user = require_auth();
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if (!$name || !$desc) fail('Weka jina na maelezo ya mradi.', 422);

    $zipPath = !empty($_FILES['zip']) ? store_upload($_FILES['zip'], 'projects', PROJECT_EXT, MAX_PROJECT_SIZE) : null;
    $sqlPath = !empty($_FILES['sql']) ? store_upload($_FILES['sql'], 'projects', SQL_EXT, MAX_PROJECT_SIZE) : null;
    $imagePath = !empty($_FILES['image']) ? store_upload($_FILES['image'], 'projects', IMAGE_EXT, MAX_IMAGE_SIZE) : null;

    $stmt = db()->prepare(
        'INSERT INTO projects (owner_id, name, category, description, technology, db_type, version, github_url, zip_path, sql_path, image_path, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending_review")'
    );
    $stmt->execute([
        $user['id'], $name, $_POST['category'] ?? null, $desc, $_POST['technology'] ?? null,
        $_POST['db_type'] ?? null, $_POST['version'] ?? '1.0.0', $_POST['github_url'] ?? null, $zipPath, $sqlPath, $imagePath,
    ]);

    ok(['id' => (int)db()->lastInsertId()], 'Mradi umepakiwa. Hali: Inasubiri ukaguzi.', 201);
}

function projects_set_status(int $id, array $b): void {
    require_role(['admin', 'super_admin']);
    $status = $b['status'] ?? '';
    if (!in_array($status, ['approved', 'rejected'], true)) fail('Hali si sahihi.', 422);
    db()->prepare('UPDATE projects SET status = ? WHERE id = ?')->execute([$status, $id]);
    ok([], 'Hali ya mradi imesasishwa.');
}
