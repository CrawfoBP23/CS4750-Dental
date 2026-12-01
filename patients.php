<h1>Patients</h1><a class="button" href="?page=patient-form">Add Patient</a>
<form method="get"><input type="hidden" name="page" value="patients"><label>Search by name<input name="q" value="<?=h($_GET['q']??'')?>"></label><button>Search</button></form>
<table><thead><tr><th>Name</th><th>Birth date</th><th>Preferred provider</th><th>Action</th></tr></thead><tbody>
<?php foreach(query("SELECT P.patientID,P.firstName,P.lastName,P.DoB, CONCAT(Pr.firstName,' ',Pr.lastName) AS provider FROM Patient P LEFT JOIN Provider Pr ON P.preferredProviderID=Pr.providerID WHERE CONCAT(P.firstName,' ',P.lastName) LIKE ? ORDER BY P.lastName,P.firstName LIMIT 200",['%'.($_GET['q']??'').'%']) as $r): ?>
<tr><td><?=h($r['firstName'].' '.$r['lastName'])?></td><td><?=h($r['DoB'])?></td><td><?=h($r['provider'])?></td><td><a href="?page=patient-form&id=<?=h($r['patientID'])?>">Edit</a></td></tr><?php endforeach; ?></tbody></table><p>Showing up to 200 matching patients.</p>
