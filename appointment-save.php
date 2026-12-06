<?php
// Sidney: This added appointments and is designed to run before heeader.php, sorta like patient-save.php, then redirects back to the patient page
// The INSERT fires Maya's overbookedTrigger, which blocks past Scheduled appointments. If it blocks the INSERT, its message is shown on the patient page in red
if (!defined('APP_ACCESS')) { http_response_code(403); exit('Access denied'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) { http_response_code(403); exit('Invalid request.'); }

$id = filter_var($_POST['patientID'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) { http_response_code(422); exit('Invalid patient ID.'); }
$back = '?page=patient&id=' . $id . '#appointments';

try {
    $provider = filter_var($_POST['providerID'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', (string)($_POST['apptDate'] ?? ''));
    $time = DateTimeImmutable::createFromFormat('!H:i', substr((string)($_POST['apptTime'] ?? ''), 0, 5));
    $status = $_POST['apptStatus'] ?? '';
    if (!$provider) throw new InvalidArgumentException('Choose a provider.');
    if (!$date || $date->format('Y-m-d') !== $_POST['apptDate']) throw new InvalidArgumentException('Invalid date.');
    if (!$time) throw new InvalidArgumentException('Invalid time.');
    if (!in_array($status, APPT_STATUSES, true)) throw new InvalidArgumentException('Invalid status.');

    // apptID is left out because Appointment.apptID is AUTO_INCREMENT
    query('INSERT INTO Appointment (apptDate, apptTime, apptStatus, patientID, providerID) VALUES (?,?,?,?,?)',
        [$date->format('Y-m-d'), $time->format('H:i:s'), $status, $id, $provider]);
    $_SESSION['appt_flash'] = ['ok' => true, 'msg' => 'Appointment added for ' . $date->format('M j, Y') . ' at ' . $time->format('g:i A') . '.'];
} catch (InvalidArgumentException $e) {
    $_SESSION['appt_flash'] = ['ok' => false, 'msg' => $e->getMessage()];
} catch (PDOException $e) {
    // If one of the triggers mentioned at the beginning blocked the appointment (error code 45000), 
    // show its message, like "Provider is already booked"
    // For any other database error, show a general message (useful for demo purposes)
    error_log('Add appointment failed: ' . $e->getMessage());
    $_SESSION['appt_flash'] = ['ok' => false, 'msg' => $e->getCode() === '45000'
        ? ($e->errorInfo[2] ?? 'Rejected by database rule.')
        : 'Unable to add appointment. No changes were made.'];
}
header('Location: ' . $back, true, 303);
exit;
