<?php
// Delete Patient (Veda). Runs before header.php, like patient-save.php.
// Deleting a patient also deletes their appointments and policies (total participation in the E-R design).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) { http_response_code(403); exit('Invalid request.'); }
$id = filter_var($_POST['patientID'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) { http_response_code(422); exit('Invalid patient ID.'); }

$pdo = db();
try {
    $pdo->beginTransaction();
    $p = query('SELECT firstName, lastName FROM Patient WHERE patientID = ? FOR UPDATE', [$id])->fetch();
    if (!$p) throw new InvalidArgumentException('Patient not found.');
    query('DELETE I FROM Includes I JOIN Appointment A ON I.apptID = A.apptID WHERE A.patientID = ?', [$id]);
    query('DELETE FROM Appointment WHERE patientID = ?', [$id]);
    query('DELETE FROM Insurance_Policy WHERE patientID = ?', [$id]);
    query('DELETE FROM Patient_Allergy WHERE patientID = ?', [$id]);
    query('DELETE FROM Patient_Condition WHERE patientID = ?', [$id]);
    query('DELETE FROM MinorPatient WHERE patientID = ?', [$id]);
    // A guardian who is also a patient stays on file as a guardian (is_patient link is cleared).
    query('UPDATE Guardian SET patientID = NULL WHERE patientID = ?', [$id]);
    query('DELETE FROM Patient WHERE patientID = ?', [$id]);
    $pdo->commit();
    $_SESSION['flash'] = 'Deleted ' . $p['firstName'] . ' ' . $p['lastName'] . '.';
    header('Location: ?page=patients', true, 303);
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Delete patient failed: ' . $e->getMessage());
    http_response_code($e instanceof InvalidArgumentException ? 422 : 500);
    require __DIR__ . '/header.php';
    echo '<p class="error">' . h($e instanceof InvalidArgumentException ? $e->getMessage() : 'Unable to delete patient. No changes were made.') . '</p><p><a href="?page=patients">Return to patients</a></p></main></body></html>';
}
