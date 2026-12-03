<?php
session_start();
require __DIR__.'/connect-db.php';
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function query($sql, $args=[]): PDOStatement { $s=db()->prepare($sql); $s->execute($args); return $s; }
$page = $_GET['page'] ?? 'home';
// Maya: set this session value only after verifying credentials; add role checks as needed.
$local = PHP_SAPI === 'cli-server' && getenv('DEV_MODE') === '1' && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'],true);
if (!$local && empty($_SESSION['user_id'])) {
    if (is_file(__DIR__.'/login.php')) { require __DIR__.'/login.php'; } else { http_response_code(503); echo 'Login integration pending. Local development only.'; }
    exit;
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
try {
    if ($page === 'patient-save') { require __DIR__.'/patient-save.php'; exit; }
    if ($page === 'patient-delete') { require __DIR__.'/patient-delete.php'; exit; }
    require __DIR__.'/header.php';
    switch ($page) {
        case 'home': echo '<h1>Dental practice</h1><p>Use the navigation to manage patients.</p>'; break;
        case 'test-db': require __DIR__.'/test-db.php'; break;
        case 'patients': require __DIR__.'/patients.php'; break;
        case 'patient': require __DIR__.'/patient.php'; break;
        case 'patient-form': require __DIR__.'/patient-form.php'; break;
        default: http_response_code(404); echo '<h1>Page not found</h1>';
    }
} catch (Throwable $e) { error_log(get_class($e).' in application'); http_response_code(500); echo '<p>Unable to complete the request. Check database configuration or contact your administrator.</p>'; }
echo '</main></body></html>';
