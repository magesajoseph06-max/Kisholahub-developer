<?php
/**
 * Kishola Developer Hub — Configuration (simple, procedural PDO).
 * Badilisha DB_* kulingana na hosting yako (XAMPP/Laragon/cPanel).
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'kishola_db');
define('DB_USER', 'Magesa');
define('DB_PASS', 'Magesa772##');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_MATERIAL_SIZE', 100 * 1024 * 1024); // 100MB
define('MAX_PROJECT_SIZE', 50 * 1024 * 1024);   // 50MB
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024);      // 5MB (logo/background)
define('MATERIAL_EXT', ['pdf','doc','docx','ppt','pptx','zip','png','jpg','jpeg','mp4']);
define('PROJECT_EXT', ['zip']);
define('SQL_EXT', ['sql']);
define('IMAGE_EXT', ['png','jpg','jpeg','webp','svg']);
define('SESSION_TTL_MINUTES', 30);
define('LOGIN_MAX_ATTEMPTS', 3);
define('LOGIN_LOCKOUT_MINUTES', 15);

/**
 * Muunganiko mmoja wa PDO unaotumika mfumo mzima.
 * Prepared statements pekee zinatumika kila mahali — hakuna SQL
 * ya kuunganisha kwa string (inazuia SQL injection).
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

/**
 * CORS rahisi: ruhusu ombi kutoka kwa asili yoyote (mfumo huu hauhifadhi
 * cookies za browser — auth inatumia Bearer token, hivyo ni salama kufungua
 * "*"). Badilisha kuwa domain mahususi ukiwa production.
 */
function send_cors_headers(): void {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}
