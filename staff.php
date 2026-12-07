<?php
if (!defined('APP_ACCESS')) {
    http_response_code(403);
    exit('Access denied');
}
if (!isAdmin()){
	http_response_code(403);
	exit("Access denied");
}
$q = $_GET['q'] ?? '';
if (!is_string($q)) {
	$q = '';
}?>
<h1>Staff</h1>
<a class="button" href="?page=staff-form">Add Staff</a>
<form method="get" class="search-form">
    <input type="hidden" name="page" value="staff">
    <label>Search by name
        <input class="search-bar" name="q" value="<?=h($q)?>">
    </label>
    <button>Search</button>
</form>
<div class="table-scroll"><table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach(query("SELECT username, firstName, lastName, role, active FROM Staff WHERE CONCAT(firstName,' ', lastName) LIKE ? ORDER BY lastName, firstName LIMIT 200",['%'.$q.'%']) as $r): ?>
        <tr>
            <td><?=h($r['firstName'].' '.$r['lastName'])?></td>
            <td><?=h($r['username'])?></td>
            <td><?=h(ucfirst($r['role']))?></td>
            <td><?=$r['active'] ? 'Active' : 'Inactive' ?></td>
            <td><a href="?page=staff-form&id=<?=h(rawurlencode($r['username']))?>">Edit</a></td>
        </tr><?php endforeach; ?>
    </tbody>
</table></div>
<p>Showing up to 200 matching staff.</p>
<style>
    .button {
        display: inline-block;
        margin-bottom: 20px;
    }
    .search-form {
        margin-bottom: 24px;
    }
    .search-bar{
        margin-bottom: 10px;
    }
</style>