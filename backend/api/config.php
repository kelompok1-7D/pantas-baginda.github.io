<?php
/* KONFIGURASI - jangan isi rahasia di sini. Salin config.local.example.php menjadi
   config.local.php (di folder yang sama), lalu isi dengan data hosting Anda. */
$lokal = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];
define('DB_HOST', $lokal['DB_HOST'] ?? 'localhost');
define('DB_NAME', $lokal['DB_NAME'] ?? 'simondes_baginda');
define('DB_USER', $lokal['DB_USER'] ?? 'root');
define('DB_PASS', $lokal['DB_PASS'] ?? '');
define('SETUP_KEY', $lokal['SETUP_KEY'] ?? '');
define('ALLOWED_ORIGINS', $lokal['ALLOWED_ORIGINS'] ?? []);   // asal frontend yang diizinkan (CORS)
const UPLOAD_DIR = __DIR__ . '/../uploads/';   // lokasi simpan foto di server
const UPLOAD_URL = 'uploads/';                 // relatif terhadap induk folder api/
const MAX_UPLOAD = 3 * 1024 * 1024;            // 3 MB
const SESI_JAM = 8;                            // masa berlaku token admin

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Vary: Origin');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && in_array($origin, ALLOWED_ORIGINS, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Headers: Authorization, Content-Type');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Max-Age: 600');
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') { http_response_code(204); exit; }

function out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function fail($msg, $code = 400) { out(['error' => $msg], $code); }

function db() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            fail('Tidak dapat terhubung ke database. Pastikan MySQL berjalan, database sudah diimpor, dan api/config.php benar.', 500);
        }
    }
    return $pdo;
}
function bearer() {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($h === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) if (strcasecmp($k, 'Authorization') === 0) $h = $v;
    }
    return preg_match('/^Bearer\s+([a-f0-9]{64})$/i', $h, $m) ? $m[1] : '';
}
function isAdmin() {
    $t = bearer();
    if ($t === '') return false;
    $st = db()->prepare('SELECT 1 FROM sesi WHERE token_hash = ? AND kedaluwarsa > NOW()');
    $st->execute([hash('sha256', $t)]);
    return (bool)$st->fetchColumn();
}
function needAdmin() { if (!isAdmin()) fail('Akses ditolak. Silakan masuk sebagai admin.', 401); }
function body() {
    $j = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($j) ? $j : [];
}
set_exception_handler(function ($e) {
    error_log('PANTAS: ' . $e->getMessage());
    fail('Terjadi kesalahan pada server. Periksa log PHP/Apache.', 500);
});
