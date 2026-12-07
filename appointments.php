<?php
// Sidney: Adds the appointment history and add appointment form, which is included by patient.php, which sets $id
// Adding an appointment INSERTs into Appointment, firing the triggers for the demo
if (!defined('APP_ACCESS')) { http_response_code(403); exit('Access denied'); }

// Gets this patient's appointments, strting with the newest first; it shows the services done at each visit as well
$appts = query("SELECT A.apptID, A.apptDate, A.apptTime, A.apptStatus,
        CONCAT(Pr.firstName,' ',Pr.lastName) AS provider,
        GROUP_CONCAT(S.serviceName ORDER BY S.serviceName SEPARATOR ', ') AS services
    FROM Appointment A
    JOIN Provider Pr ON A.providerID = Pr.providerID
    LEFT JOIN Includes I ON I.apptID = A.apptID
    LEFT JOIN Service S ON S.serviceCode = I.serviceCode
    WHERE A.patientID = ?
    GROUP BY A.apptID, A.apptDate, A.apptTime, A.apptStatus, Pr.firstName, Pr.lastName
    ORDER BY A.apptDate DESC, A.apptTime DESC", [$id])->fetchAll();
$apptProviders = query('SELECT providerID, firstName, lastName, specialty FROM Provider ORDER BY lastName, firstName')->fetchAll();

$apptFlash = $_SESSION['appt_flash'] ?? null;
unset($_SESSION['appt_flash']);
?>
<?php if ($apptFlash): ?>
  <p class="<?= $apptFlash['ok'] ? 'notice' : 'error' ?>"><?= h($apptFlash['msg']) ?></p>
<?php endif; ?>

<div class="table-scroll"><table>
  <thead><tr><th>Date</th><th>Time</th><th>Provider</th><th>Services</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($appts as $a): ?>
    <tr>
      <td><?= h($a['apptDate']) ?></td>
      <td><?= h(date('g:i A', strtotime($a['apptTime']))) ?></td>
      <td><?= h($a['provider']) ?></td>
      <td><?= h($a['services'] ?? '—') ?></td>
      <td><?= h($a['apptStatus']) ?></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$appts): ?><tr><td colspan="5">No appointments on file.</td></tr><?php endif; ?>
  </tbody>
</table></div>

<h3>Add appointment</h3>
<!-- Add Appointment form where appointment-save.php saves it, which fires Maya's overbookedTrigger -->
<form method="post" action="?page=appointment-save">
  <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
  <input type="hidden" name="patientID" value="<?= h($id) ?>">
  <div class="fields">
    <label>Date *<input type="date" name="apptDate" required></label>
    <label>Time *<input type="time" name="apptTime" required></label>
    <label>Provider *
      <select name="providerID" required>
        <?php foreach ($apptProviders as $r): ?>
          <option value="<?= h($r['providerID']) ?>"><?= h($r['firstName'] . ' ' . $r['lastName'] . ' — ' . $r['specialty']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Status *
      <select name="apptStatus">
        <?php foreach (APPT_STATUSES as $s): ?><option><?= h($s) ?></option><?php endforeach; ?>
      </select>
    </label>
  </div>
  <p><button type="submit">Add appointment</button></p>
</form>
