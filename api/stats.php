<?php
/** Namba za "Community in Numbers" kwenye homepage — PUBLIC. */

function stats_get(): void {
    $userStats = db()->query(
        'SELECT
            COUNT(*) AS total_users,
            SUM(CASE WHEN role = "student" THEN 1 ELSE 0 END) AS student_users,
            SUM(CASE WHEN role IN ("admin", "super_admin") THEN 1 ELSE 0 END) AS admin_users
         FROM users
         WHERE status = "active"'
    )->fetch();

    $users = (int)($userStats['total_users'] ?? 0);
    $studentUsers = (int)($userStats['student_users'] ?? 0);
    $adminUsers = (int)($userStats['admin_users'] ?? 0);

    $projects = (int)db()->query('SELECT COUNT(*) c FROM projects')->fetch()['c'];
    $deployments = (int)db()->query('SELECT COUNT(*) c FROM deployment_requests')->fetch()['c'];
    $materials = (int)db()->query('SELECT COUNT(*) c FROM materials WHERE status = "published"')->fetch()['c'];

    ok([
        'registered_users' => $users,
        'student_users' => $studentUsers,
        'admin_users' => $adminUsers,
        'projects_uploaded' => $projects,
        'deployment_requests' => $deployments,
        'learning_materials' => $materials,
    ]);
}
