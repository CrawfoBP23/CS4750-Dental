<?php
// Patient List (Veda): search by name or ID, sort, filter by provider and insurance plan.
$q = trim((string)($_GET['q'] ?? ''));
$sort = ($_GET['sort'] ?? 'az') === 'za' ? 'za' : 'az';
$provider = filter_var($_GET['provider'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$plan = trim((string)($_GET['plan'] ?? ''));

$where = [];
$args = [];
if ($q !== '') {
    $cond = "(CONCAT(P.firstName,' ',P.lastName) LIKE ? OR CONCAT(P.lastName,' ',P.firstName) LIKE ?";
    $args[] = "%$q%";
    $args[] = "%$q%";
    if (ctype_digit($q)) { $cond .= ' OR P.patientID = ?'; $args[] = (int)$q; }
    $where[] = $cond . ')';
}
if ($provider) { $where[] = 'P.preferredProviderID = ?'; $args[] = $provider; }
if ($plan !== '') { $where[] = 'EXISTS (SELECT 1 FROM Insurance_Policy IP WHERE IP.patientID = P.patientID AND IP.planCode = ?)'; $args[] = $plan; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$dir = $sort === 'za' ? 'DESC' : 'ASC';

$total = (int)query("SELECT COUNT(*) FROM Patient P $whereSql", $args)->fetchColumn();
$rows = query("SELECT P.patientID, P.firstName, P.lastName, P.DoB, CONCAT(Pr.firstName,' ',Pr.lastName) AS provider,
        (SELECT GROUP_CONCAT(IPl.planName ORDER BY IPl.planName SEPARATOR ', ')
           FROM Insurance_Policy IP JOIN Insurance_Plan IPl ON IP.planCode = IPl.planCode
          WHERE IP.patientID = P.patientID) AS plans
    FROM Patient P LEFT JOIN Provider Pr ON P.preferredProviderID = Pr.providerID
    $whereSql ORDER BY P.lastName $dir, P.firstName $dir, P.patientID LIMIT 200", $args)->fetchAll();

$providers = query('SELECT providerID, firstName, lastName FROM Provider ORDER BY lastName, firstName')->fetchAll();
$plans = query('SELECT planCode, planName FROM Insurance_Plan ORDER BY planName')->fetchAll();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<div class="page-heading"><div><h1>Patient directory</h1><p class="subtitle">Manage patient records, providers and insurance information.</p></div><a class="button" href="?page=patient-form"><?= ui_icon('plus') ?> Add Patient</a></div>
<?php if ($flash): ?><p class="notice"><?= h($flash) ?></p><?php endif; ?>


<form method="get" id="patientFilters" class="filters">
  <input type="hidden" name="page" value="patients">
  <label>Search by name or patient ID
    <input type="search" name="q" value="<?= h($q) ?>" placeholder="e.g. Smith or 42" autocomplete="off">
  </label>
  <label>Sort
    <select name="sort">
      <option value="az" <?= $sort === 'az' ? 'selected' : '' ?>>Last name A–Z</option>
      <option value="za" <?= $sort === 'za' ? 'selected' : '' ?>>Last name Z–A</option>
    </select>
  </label>
  <label>Preferred provider
    <select name="provider">
      <option value="">All providers</option>
      <?php foreach ($providers as $p): ?>
        <option value="<?= h($p['providerID']) ?>" <?= $provider == $p['providerID'] ? 'selected' : '' ?>><?= h($p['firstName'] . ' ' . $p['lastName']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Insurance plan
    <select name="plan">
      <option value="">All plans</option>
      <?php foreach ($plans as $p): ?>
        <option value="<?= h($p['planCode']) ?>" <?= $plan === $p['planCode'] ? 'selected' : '' ?>><?= h($p['planName']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <noscript><button type="submit">Apply</button></noscript>
  <a href="?page=patients" class="clear">Clear</a>
</form>

<div id="results">
<div class="stats"><div class="stat"><?= ui_icon('users') ?><span>Matching patients</span><strong><?= number_format($total) ?></strong></div><div class="stat"><?= ui_icon('list') ?><span>Displayed records</span><strong><?= count($rows) ?></strong></div><div class="stat"><?= ui_icon('provider') ?><span>Providers</span><strong><?= count($providers) ?></strong></div><div class="stat"><?= ui_icon('shield') ?><span>Insurance plans</span><strong><?= count($plans) ?></strong></div></div>
  <p class="count">Showing <?= count($rows) ?> of <?= $total ?> matching patients<?= $total > 200 ? ' (narrow your search to see the rest)' : '' ?>.</p>
  <div class="table-scroll"><table>
    <thead><tr><th>ID</th><th>Name</th><th>Date of birth</th><th>Preferred provider</th><th>Insurance</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): $name = $r['firstName'] . ' ' . $r['lastName']; ?>
      <tr>
        <td><?= h($r['patientID']) ?></td>
        <td><a class="patient-name" href="?page=patient&id=<?= h($r['patientID']) ?>"><span class="avatar" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($r['firstName'],0,1).mb_substr($r['lastName'],0,1))) ?></span><?= h($r['lastName'] . ', ' . $r['firstName']) ?></a></td>
        <td><?= h($r['DoB']) ?></td>
        <td><?= h($r['provider'] ?? '—') ?></td>
        <td><?= h($r['plans'] ?? '—') ?></td>
        <td class="actions">
          <a href="?page=patient&id=<?= h($r['patientID']) ?>"><?= ui_icon('eye') ?> View</a>
          <a href="?page=patient-form&id=<?= h($r['patientID']) ?>"><?= ui_icon('edit') ?> Edit</a>
          <button type="button" class="link danger" data-delete-id="<?= h($r['patientID']) ?>" data-delete-name="<?= h($name) ?>"><?= ui_icon('trash') ?> Delete</button>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6">No patients match these filters.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>

<?php require __DIR__ . '/delete-dialog.php'; ?>

<script>
// Live search: refresh only the results table as the user types or changes a filter.
(() => {
  const form = document.getElementById('patientFilters');
  let timer, controller;
  async function refresh() {
    const params = new URLSearchParams(new FormData(form));
    const url = '?' + params.toString();
    history.replaceState(null, '', url);
    controller?.abort();
    controller = new AbortController();
    try {
      const html = await fetch(url, { signal: controller.signal }).then(r => r.text());
      const fresh = new DOMParser().parseFromString(html, 'text/html').getElementById('results');
      if (fresh) document.getElementById('results').replaceWith(fresh);
    } catch (e) { if (e.name !== 'AbortError') form.submit(); }
  }
  form.q.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(refresh, 250); });
  form.querySelectorAll('select').forEach(s => s.addEventListener('change', refresh));
  form.addEventListener('submit', e => { e.preventDefault(); refresh(); });
})();
</script>
