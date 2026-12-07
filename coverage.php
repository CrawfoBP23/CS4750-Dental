<?php
// Sidney: This is the Coverage Rules screen, which shows what a patient's insurance covers, so the front desk can check before a visit
// How it works:
//   1. Staff pick a patient from the dropdown (or click "View coverage rules" on a
//      patient's page, which opens this screen with that patient already selected)
//   2. The page runs the stored procedure: CALL dental_db.showCoverage(patientID)
//   3. The results are shown as a table with the columns coming straight from the procedure
//      (ex. the plan, the service, how often it's covered, any age limit, and the
//      percent covered), so the table still works if what the procedure returns is ever changed
// If the patient has no insurance, or their plan has no rules on file, the page says that instead of showing an empty table
if (!defined('APP_ACCESS')) { http_response_code(403); exit('Access denied'); }

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$patients = query('SELECT patientID, firstName, lastName FROM Patient ORDER BY lastName, firstName')->fetchAll();

$rows = [];
$name = null;
if ($id) {
    foreach ($patients as $p) {
        if ((int)$p['patientID'] === $id) $name = $p['firstName'] . ' ' . $p['lastName'];
    }
    if ($name !== null) {
        // Runs Maya's stored procedure. The ? keeps the patient ID safe from SQL injection
        $stmt = query('CALL dental_db.showCoverage(?)', [$id]);
        $rows = $stmt->fetchAll();
        // A CALL also returns a status result; close it so later queries on this connection work
        while ($stmt->nextRowset()) {}
        $stmt->closeCursor();
    }
}
?>
<h1>Coverage Rules</h1>

<form method="get" class="fields" style="max-width:520px;align-items:end">
  <input type="hidden" name="page" value="coverage">
  <label>Patient
    <select name="id" onchange="this.form.submit()" required>
      <option value="">Choose a patient</option>
      <?php foreach ($patients as $p): ?>
        <option value="<?= h($p['patientID']) ?>" <?= $id === (int)$p['patientID'] ? 'selected' : '' ?>>
          <?= h($p['lastName'] . ', ' . $p['firstName'] . ' (#' . $p['patientID'] . ')') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <noscript><button type="submit">Show</button></noscript>
</form>

<?php if ($id && $name === null): ?>
  <p class="error">Patient not found.</p>
<?php elseif ($id): ?>
  <h2><?= h($name) ?> <a style="font-size:16px;font-weight:normal" href="?page=patient&id=<?= h($id) ?>">view patient</a></h2>
  <?php if (!$rows): ?>
    <p>No coverage rules found. The patient may have no insurance, or their plan has no rules on file.</p>
  <?php else: ?>
    <!-- columns come straight from showCoverage, so it should always work no matter if something is changed -->
    <div class="table-scroll"><table>
      <thead><tr><?php foreach (array_keys($rows[0]) as $col): ?><th><?= h($col) ?></th><?php endforeach; ?></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><?php foreach ($r as $v): ?><td><?= h($v ?? '—') ?></td><?php endforeach; ?></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
<?php endif; ?>
