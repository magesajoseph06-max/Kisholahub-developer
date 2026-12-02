<?php
/**
 * Kishola Developer Hub — API router.
 * Kila ombi kwenda api/index.php?r=... linapita hapa. Routing inatumia
 * query string ?r= (sio PATH_INFO wala .htaccess) — inafanya kazi kwenye
 * PHP/Apache yoyote (XAMPP, Laragon, cPanel) bila usanidi wowote wa ziada.
 */

require_once __DIR__ . '/functions.php';
send_cors_headers();

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/subjects.php';
require_once __DIR__ . '/materials.php';
require_once __DIR__ . '/projects.php';
require_once __DIR__ . '/deployments.php';
require_once __DIR__ . '/admins.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/announcements.php';
require_once __DIR__ . '/account-recovery.php';
require_once __DIR__ . '/messages.php';
require_once __DIR__ . '/stats.php';

// ---- Njia (path) ya ombi — kupitia query string ?r=... ----
// Mfano: http://localhost/kishola/api/index.php?r=materials/5/view
// Njia hii HAIHITAJI PATH_INFO wala mod_rewrite — inafanya kazi kwenye
// PHP/Apache yoyote bila usanidi wowote wa ziada (rahisi kwa XAMPP).
$path = trim($_GET['r'] ?? '', '/');
$seg = array_values(array_filter(explode('/', $path)));
$method = $_SERVER['REQUEST_METHOD'];

$r0 = $seg[0] ?? '';
$r1 = $seg[1] ?? '';
$r2 = $seg[2] ?? '';
$r3 = $seg[3] ?? '';

try {
    switch (true) {
        // ---- AUTH ----
        case $r0 === 'auth' && $r1 === 'register' && $method === 'POST':      auth_register(body()); break;
        case $r0 === 'auth' && $r1 === 'login' && $method === 'POST':         auth_login(body()); break;
        case $r0 === 'auth' && $r1 === 'reset-password' && $method === 'POST': auth_reset_password(body()); break;
        case $r0 === 'auth' && $r1 === 'me' && $method === 'GET':             auth_me(); break;
        case $r0 === 'auth' && $r1 === 'logout' && $method === 'POST':        auth_logout(); break;

        // ---- ACCOUNT RECOVERY (admin issues one-time reset codes) ----
        case $r0 === 'account-recovery' && $r1 === 'users' && $method === 'GET': account_recovery_users(); break;
        case $r0 === 'account-recovery' && $r1 === 'history' && $method === 'GET': account_recovery_history(); break;
        case $r0 === 'account-recovery' && $r1 !== '' && ctype_digit($r1) && $method === 'POST':
            account_recovery_issue((int)$r1); break;

        // ---- SUBJECTS (public read; admin create) ----
        case $r0 === 'subjects' && $method === 'GET':  subjects_list(); break;
        case $r0 === 'subjects' && $method === 'POST': subjects_create(body()); break;

        // ---- MATERIALS (public search/view; admin upload/delete) ----
        case $r0 === 'materials' && $r1 === '' && $method === 'GET':            materials_search(); break;
        case $r0 === 'materials' && ($seg[2] ?? '') === 'answers' && ($seg[3] ?? '') === 'view' && $method === 'GET':
            materials_view((int)$r1, true); break;
        case $r0 === 'materials' && $r2 === 'view' && $method === 'GET':        materials_view((int)$r1); break;
        case $r0 === 'materials' && $r1 === 'admin' && $method === 'GET':       materials_all_for_admin(); break;
        case $r0 === 'materials' && $r1 === '' && $method === 'POST':           materials_upload(); break;
        case $r0 === 'materials' && $r1 !== '' && $method === 'DELETE':         materials_delete((int)$r1); break;

        // ---- PROJECTS (public showcase; auth to create; admin moderates) ----
        case $r0 === 'projects' && $r1 === 'showcase' && $method === 'GET': projects_showcase(); break;
        case $r0 === 'projects' && $r1 === 'mine' && $method === 'GET':     projects_mine(); break;
        case $r0 === 'projects' && $r1 === '' && $method === 'GET':         projects_all(); break;
        case $r0 === 'projects' && ctype_digit($r1) && $r2 === 'files' && $method === 'GET':
            projects_download_file((int)$r1, $r3); break;
        case $r0 === 'projects' && $r1 === '' && $method === 'POST':        projects_create(); break;
        case $r0 === 'projects' && $r2 === 'status' && $method === 'PUT':   projects_set_status((int)$r1, body()); break;

        // ---- DEPLOYMENTS (auth required) ----
        case $r0 === 'deployments' && $r1 === 'mine' && $method === 'GET': deployments_mine(); break;
        case $r0 === 'deployments' && $r1 === '' && $method === 'GET':     deployments_all(); break;
        case $r0 === 'deployments' && $r1 === '' && $method === 'POST':    deployments_create(body()); break;
        case $r0 === 'deployments' && $r1 !== '' && $method === 'PUT':     deployments_update((int)$r1, body()); break;

        // ---- ADMINS (super_admin only) ----
        case $r0 === 'admins' && $r1 === '' && $method === 'GET':      admins_list(); break;
        case $r0 === 'admins' && $r1 === '' && $method === 'POST':     admins_create(body()); break;
        case $r0 === 'admins' && $r2 === 'status' && $method === 'PUT': admins_set_status((int)$r1, body()); break;
        case $r0 === 'admins' && $r1 !== '' && $method === 'DELETE':   admins_delete((int)$r1); break;

        // ---- SETTINGS (public read; super_admin update/branding) ----
        case $r0 === 'settings' && $r1 === 'branding' && $method === 'POST': settings_branding(); break;
        case $r0 === 'settings' && $r1 === '' && $method === 'GET':          settings_get(); break;
        case $r0 === 'settings' && $r1 === '' && $method === 'PUT':          settings_update(body()); break;

        // ---- ANNOUNCEMENTS (public read; admin management) ----
        case $r0 === 'announcements' && $r1 === 'admin' && $method === 'GET': announcements_admin_list(); break;
        case $r0 === 'announcements' && $r1 === '' && $method === 'GET':      announcements_list(); break;
        case $r0 === 'announcements' && $r1 === '' && $method === 'POST':     announcements_create(body()); break;
        case $r0 === 'announcements' && $r2 === 'status' && $method === 'PUT': announcements_set_status((int)$r1, body()); break;
        case $r0 === 'announcements' && $r1 !== '' && $method === 'DELETE':   announcements_delete((int)$r1); break;

        // ---- MESSAGES (auth to send; admin reads) ----
        case $r0 === 'messages' && $method === 'POST': messages_create(body()); break;
        case $r0 === 'messages' && $method === 'GET':  messages_list(); break;

        // ---- STATS (public) ----
        case $r0 === 'stats' && $method === 'GET': stats_get(); break;

        default:
            fail('Route haipo: ' . $method . ' /' . $path, 404);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    fail('Hitilafu ya ndani ya server.', 500);
}
