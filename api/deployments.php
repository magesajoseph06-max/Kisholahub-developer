<?php
/** Deployment requests: auth required to create; admin manages status. */

function deployments_mine(): void {
    $user = require_auth();
    $stmt = db()->prepare(
        'SELECT d.*, p.name AS project_name, p.technology
         FROM deployment_requests d JOIN projects p ON p.id = d.project_id
         WHERE d.requested_by = ? ORDER BY d.updated_at DESC'
    );
    $stmt->execute([$user['id']]);
    ok($stmt->fetchAll());
}

function deployments_all(): void {
    require_role(['admin', 'super_admin']);
    $rows = db()->query(
        'SELECT d.*, p.name AS project_name, p.technology, u.full_name AS owner_name, u.email AS owner_email
         FROM deployment_requests d
         JOIN projects p ON p.id = d.project_id
         JOIN users u ON u.id = d.requested_by
         ORDER BY d.updated_at DESC'
    )->fetchAll();
    ok($rows);
}

function deployments_create(array $b): void {
    $user = require_auth();
    $projectId = (int)($b['project_id'] ?? 0);
    if (!$projectId) fail('Chagua mradi.', 422);

    $stmt = db()->prepare('SELECT * FROM projects WHERE id = ? AND owner_id = ?');
    $stmt->execute([$projectId, $user['id']]);
    $project = $stmt->fetch();
    if (!$project) fail('Mradi haukupatikana au si wako.', 404);
    if ($project['status'] !== 'approved') fail('Mradi lazima uidhinishwe na admin kabla ya deployment.', 422);

    $dup = db()->prepare('SELECT id FROM deployment_requests WHERE project_id = ? AND status NOT IN ("deployed","failed")');
    $dup->execute([$projectId]);
    if ($dup->fetch()) fail('Tayari kuna ombi linaloendelea kwa mradi huu.', 409);

    $stmt = db()->prepare(
        'INSERT INTO deployment_requests (project_id, requested_by, hosting_type, domain_preference, extra_notes, status)
         VALUES (?, ?, ?, ?, ?, "pending")'
    );
    $stmt->execute([$projectId, $user['id'], $b['hosting_type'] ?? null, $b['domain_preference'] ?? null, $b['extra_notes'] ?? null]);

    ok(['id' => (int)db()->lastInsertId()], 'Ombi la deployment limetumwa.', 201);
}

function deployments_update(int $id, array $b): void {
    $admin = require_role(['admin', 'super_admin']);
    $status = $b['status'] ?? null;
    $liveUrl = $b['live_url'] ?? null;
    $notes = $b['admin_notes'] ?? null;

    if ($status && !in_array($status, ['pending','reviewing','processing','deployed','failed'], true)) fail('Hali si sahihi.', 422);
    if ($status === 'deployed' && empty($liveUrl)) fail('Weka Live URL kabla ya kuweka alama "deployed".', 422);

    db()->prepare('UPDATE deployment_requests SET status = COALESCE(?, status), live_url = ?, admin_notes = ?, handled_by = ? WHERE id = ?')
        ->execute([$status, $liveUrl, $notes, $admin['id'], $id]);

    ok([], 'Ombi la deployment limesasishwa.');
}
