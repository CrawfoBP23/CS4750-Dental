<?php
// Sidney: This creates the insurance box for the patient form (patient-form.php, specifically the <form> section) 
// Uses $id (patientID or null when adding)
// Information is saved by insurance-save.php inside patient-save.php's trnasaction
// Each row posts policies[n][planCode], [memberID], [groupNum], [status], [policyHolder], [policyRelationship]
if (!defined('APP_ACCESS')) { http_response_code(403); exit('Access denied'); }

$plans = query('SELECT planCode, planName, carrier FROM Insurance_Plan ORDER BY planName')->fetchAll();
$policies = $id ? query('SELECT planCode, memberID, groupNum, status, policyHolder, policyRelationship
    FROM Insurance_Policy WHERE patientID = ? ORDER BY planCode', [$id])->fetchAll() : [];
$policyStatuses = POLICY_STATUSES;       // defined in index.php, match the CHECK constraints
$relationships = POLICY_RELATIONSHIPS;

// This is one policy's row, where $n is the row index and $pol holds saved values (is empty for a new row)
$policyRow = function ($n, array $pol = []) use ($plans, $policyStatuses, $relationships): string {
    $name = fn($f) => 'policies[' . $n . '][' . $f . ']';
    $opt = fn(array $list, $cur) => implode('', array_map(fn($o) =>
        '<option' . ((string)$cur === (string)$o ? ' selected' : '') . '>' . h($o) . '</option>', $list));
    ob_start(); ?>
    <div class="policy" style="border:1px solid #cad4d2;border-radius:6px;padding:14px;margin:12px 0">
      <div class="fields">
        <label>Plan *<select name="<?= $name('planCode') ?>" required>
          <option value="">Choose a plan</option>
          <?php foreach ($plans as $pl): ?>
            <option value="<?= h($pl['planCode']) ?>" <?= ($pol['planCode'] ?? '') === $pl['planCode'] ? 'selected' : '' ?>><?= h($pl['planName'] . ' — ' . $pl['carrier']) ?></option>
          <?php endforeach; ?>
        </select></label>
        <label>Member ID *<input name="<?= $name('memberID') ?>" maxlength="20" required value="<?= h($pol['memberID'] ?? '') ?>" placeholder="e.g. DD-77291"></label>
        <label>Group number<input name="<?= $name('groupNum') ?>" maxlength="20" value="<?= h($pol['groupNum'] ?? '') ?>"></label>
        <label>Status *<select name="<?= $name('status') ?>"><?= $opt($policyStatuses, $pol['status'] ?? 'Active') ?></select></label>
        <label>Policy holder *<input name="<?= $name('policyHolder') ?>" maxlength="80" required value="<?= h($pol['policyHolder'] ?? '') ?>"></label>
        <label>Holder's relationship to patient *<select name="<?= $name('policyRelationship') ?>"><?= $opt($relationships, $pol['policyRelationship'] ?? 'Self') ?></select></label>
      </div>
      <p><button type="button" class="secondary" onclick="this.closest('.policy').remove()">Remove policy</button></p>
    </div>
    <?php return ob_get_clean();
};
?>
<div id="policies">
  <?php foreach ($policies as $n => $pol) echo $policyRow($n, $pol); ?>
</div>
<?php if (!$plans): ?>
  <p class="error">No insurance plans are in the database yet, so policies can't be added.</p>
<?php else: ?>
  <button type="button" id="addPolicy">Add insurance policy</button>
  <template id="policyTemplate"><?= $policyRow('__N__') ?></template>
  <script>
  (() => {
    let next = <?= count($policies) ?>;
    document.getElementById('addPolicy').addEventListener('click', () => {
      const html = document.getElementById('policyTemplate').innerHTML.replaceAll('__N__', next++);
      document.getElementById('policies').insertAdjacentHTML('beforeend', html);
    });
  })();
  </script>
<?php endif; ?>
