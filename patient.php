<?php
// Patient Detail (Veda): the full patient record.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$p = $id ? query("SELECT P.*, CONCAT(Pr.firstName,' ',Pr.lastName) AS provider, Pr.specialty
    FROM Patient P LEFT JOIN Provider Pr ON P.preferredProviderID = Pr.providerID WHERE P.patientID = ?", [$id])->fetch() : false;
if (!$p) { http_response_code(404); echo '<h1>Patient not found</h1><p><a href="?page=patients">Return to patients</a></p>'; return; }

$allergies = query('SELECT allergy FROM Patient_Allergy WHERE patientID = ? ORDER BY allergy', [$id])->fetchAll(PDO::FETCH_COLUMN);
$conditions = query('SELECT `condition` FROM Patient_Condition WHERE patientID = ? ORDER BY `condition`', [$id])->fetchAll(PDO::FETCH_COLUMN);
$guardian = query('SELECT G.firstName, G.lastName, G.phone, G.patientID, M.relationship
    FROM MinorPatient M JOIN Guardian G ON M.guardianID = G.guardianID WHERE M.patientID = ?', [$id])->fetch();
// is_patient: this patient may also be a guardian for minors on file.
$dependents = query('SELECT P.patientID, P.firstName, P.lastName, M.relationship
    FROM Guardian G JOIN MinorPatient M ON M.guardianID = G.guardianID JOIN Patient P ON P.patientID = M.patientID
    WHERE G.patientID = ? ORDER BY P.lastName, P.firstName', [$id])->fetchAll();

$age = (new DateTimeImmutable($p['DoB']))->diff(new DateTimeImmutable('today'))->y; // derived from DoB
$name = $p['firstName'] . ' ' . $p['lastName'];
$address = trim(implode(', ', array_filter([$p['street'], $p['city'], trim(($p['state'] ?? '') . ' ' . ($p['zipCode'] ?? ''))])));
$v = fn($x) => ($x === null || $x === '') ? '—' : h($x);
?>
<style>
dl.record{display:grid;grid-template-columns:200px 1fr;gap:8px 16px;margin:0}
dl.record dt{font-weight:600;color:#4b5d5b}dl.record dd{margin:0}
.detail-actions{display:flex;gap:10px;align-items:center;margin:16px 0}
.placeholder{color:#6b7b79;font-style:italic}
ul.plain{margin:0;padding-left:20px}
</style>

<p><a href="?page=patients">← Back to patients</a></p>
<h1><?= h($name) ?> <small style="font-weight:normal;color:#6b7b79">#<?= h($p['patientID']) ?></small></h1>
<div class="detail-actions">
  <a class="button" href="?page=patient-form&id=<?= h($id) ?>">Edit patient</a>
  <button type="button" class="danger-solid" data-delete-id="<?= h($id) ?>" data-delete-name="<?= h($name) ?>">Delete patient</button>
</div>

<fieldset><legend>Patient information</legend>
<dl class="record">
  <dt>Date of birth</dt><dd><?= h($p['DoB']) ?> (age <?= $age ?>)</dd>
  <dt>Phone</dt><dd><?= $v($p['phone']) ?></dd>
  <dt>Email</dt><dd><?= $v($p['email']) ?></dd>
  <dt>Address</dt><dd><?= $v($address) ?></dd>
  <dt>Blood type</dt><dd><?= $v($p['bloodType']) ?></dd>
  <dt>Emergency contact</dt><dd><?= $p['ecName'] ? h($p['ecName']) . ($p['ecPhone'] ? ', ' . h($p['ecPhone']) : '') : '—' ?></dd>
  <dt>Preferred provider</dt><dd><?= $p['provider'] ? h($p['provider']) . ($p['specialty'] ? ' (' . h($p['specialty']) . ')' : '') : 'No preference' ?></dd>
</dl>
</fieldset>

<fieldset><legend>Medical history</legend>
<dl class="record">
  <dt>Allergies</dt><dd><?= $allergies ? '<ul class="plain"><li>' . implode('</li><li>', array_map('h', $allergies)) . '</li></ul>' : 'None on file' ?></dd>
  <dt>Conditions</dt><dd><?= $conditions ? '<ul class="plain"><li>' . implode('</li><li>', array_map('h', $conditions)) . '</li></ul>' : 'None on file' ?></dd>
</dl>
</fieldset>

<?php if ($guardian): ?>
<fieldset><legend>Guardian</legend>
<dl class="record">
  <dt>Name</dt><dd><?= $guardian['patientID']
      ? '<a href="?page=patient&id=' . h($guardian['patientID']) . '">' . h($guardian['firstName'] . ' ' . $guardian['lastName']) . '</a> (also a patient)'
      : h($guardian['firstName'] . ' ' . $guardian['lastName']) ?></dd>
  <dt>Relationship</dt><dd><?= $v($guardian['relationship']) ?></dd>
  <dt>Phone</dt><dd><?= $v($guardian['phone']) ?></dd>
</dl>
</fieldset>
<?php endif; ?>

<?php if ($dependents): ?>
<fieldset><legend>Guardian of</legend>
<ul class="plain">
<?php foreach ($dependents as $d): ?>
  <li><a href="?page=patient&id=<?= h($d['patientID']) ?>"><?= h($d['firstName'] . ' ' . $d['lastName']) ?></a><?= $d['relationship'] ? ' (' . h($d['relationship']) . ')' : '' ?></li>
<?php endforeach; ?>
</ul>
</fieldset>
<?php endif; ?>

<fieldset id="insurance"><legend>Insurance</legend>
<p class="placeholder">Reserved for insurance integration.</p>
<!-- Sid: insurance card goes here (plan, member ID, group number, link to coverage.php). $id holds the patientID. -->
</fieldset>

<fieldset id="appointments"><legend>Appointment history</legend>
<p class="placeholder">Reserved for appointment history.</p>
<!-- Sid: require appointments.php here. $id holds the patientID. -->
</fieldset>

<?php require __DIR__ . '/delete-dialog.php'; ?>
