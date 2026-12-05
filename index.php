<?php
define('APP_ACCESS', true);
session_start();
require __DIR__.'/connect-db.php';
require_once __DIR__.'/auth.php';
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function query($sql, $args=[]): PDOStatement { $s=db()->prepare($sql); $s->execute($args); return $s; }
// Sidney: Added the appointment-save and coverage roots and appointment statuses shown in the "Add Appointment" form which should match to what Maya's triggers expect 
const APPT_STATUSES = ['Scheduled', 'Completed', 'Cancelled', 'No-show'];
const POLICY_STATUSES = ['Active', 'Inactive'];
const POLICY_RELATIONSHIPS = ['Self', 'Spouse', 'Child'];
$page = $_GET['page'] ?? 'home';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
try {
    if ($page === 'logout') {require __DIR__.'/logout.php'; exit; }
    if (!isLoggedIn()){unset($_SESSION['user_id'], $_SESSION['role']); require __DIR__.'/login.php'; exit;}
    if (in_array($page, ['staff', 'staff-form', 'staff-save'], true) && !isAdmin()) { http_response_code(403); exit('Access Denied');}
    if ($page === 'patient-save') { require __DIR__.'/patient-save.php'; exit; }
    if ($page === 'patient-delete') { require __DIR__.'/patient-delete.php'; exit; }
     if ($page === 'staff-save') { require __DIR__.'/staff-save.php'; exit; }
    if ($page === 'appointment-save') { require __DIR__.'/appointment-save.php'; exit; }
    require __DIR__.'/header.php';
    switch ($page) {
        case 'home': echo '<h1>Dental practice</h1><p>Use the navigation to manage patients.</p>'; break;
        case 'test-db': require __DIR__.'/test-db.php'; break;
        case 'patients': require __DIR__.'/patients.php'; break;
        case 'patient': require __DIR__.'/patient.php'; break;
        case 'patient-form': require __DIR__.'/patient-form.php'; break;
        case 'coverage': require __DIR__.'/coverage.php'; break;
        case 'staff': require __DIR__.'/staff.php'; break;
        case 'staff-form': require __DIR__.'/staff-form.php'; break;
        default: http_response_code(404); echo '<h1>Page not found</h1>';
    }
} catch (Throwable $e) { error_log(get_class($e).': '.$e->getMessage());
error_log($e->getTraceAsString()); http_response_code(500); echo '<p>Unable to complete the request. Check database configuration or contact your administrator.</p>'; }
echo '</main></body></html>';

// Maya's test code
/*
$page = $_GET['page'] ?? 'home';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
try {
    if ($page === 'logout') {require __DIR__.'/logout.php'; exit; }
    if (!isLoggedIn()){unset($_SESSION['user_id'], $_SESSION['role']); require __DIR__.'/login.php'; exit;}
    if (in_array($page, ['staff', 'staff-form', 'staff-save'], true) && !isAdmin()) { http_response_code(403); exit('Access Denied');}
    if ($page === 'patient-save') { require __DIR__.'/patient-save.php'; exit; }
    if ($page === 'patient-delete') { require __DIR__.'/patient-delete.php'; exit; }
     if ($page === 'staff-save') { require __DIR__.'/staff-save.php'; exit; }
    require __DIR__.'/header.php';
    switch ($page) {
        case 'home': echo '<h1>Dental practice</h1><p>Use the navigation to manage patients.</p>'; break;
        case 'test-db': require __DIR__.'/test-db.php'; break;
        case 'patients': require __DIR__.'/patients.php'; break;
        case 'patient': require __DIR__.'/patient.php'; break;
        case 'patient-form': require __DIR__.'/patient-form.php'; break;
        case 'staff': require __DIR__.'/staff.php'; break;
        case 'staff-form': require __DIR__.'/staff-form.php'; break;
        default: http_response_code(404); echo '<h1>Page not found</h1>';
    }
    */
