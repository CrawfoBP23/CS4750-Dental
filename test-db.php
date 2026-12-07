<h1>Providers</h1><p>Database connection successful if this list loads.</p>
<div class="table-scroll"><table><thead><tr><th>ID</th><th>Name</th><th>Specialty</th></tr></thead><tbody>
<?php foreach(query('SELECT providerID, firstName, lastName, specialty FROM Provider ORDER BY lastName, firstName') as $r): ?>
<tr><td><?=h($r['providerID'])?></td><td><?=h($r['firstName'].' '.$r['lastName'])?></td><td><?=h($r['specialty'])?></td></tr><?php endforeach; ?></tbody></table></div>
