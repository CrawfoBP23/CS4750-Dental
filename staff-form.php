<?php
if (!defined('APP_ACCESS')) {
    http_response_code(403);
    exit('Access denied');
}
if (!isAdmin()){
	http_response_code(403);
	exit("Access denied");
}
$id=$_GET['id'] ?? '';
if (!is_string($id)){
	http_response_code(400);
	exit('Invalid username.');
}
$s=[];
if ($id !== '') {
 $s=query('SELECT username, firstName, lastName, role, active FROM Staff WHERE username = ?',[$id])->fetch();
 if (!$s) {http_response_code(404); echo '<p>Staff not found.</p>'; return;}
}
$fields=['username'=>['Username',50,true],'firstName'=>['First name',40,true],'lastName'=>['Last name',40,true]];
?>
<h1><?=$id !== '' ? 'Edit':'Add'?> Staff</h1>
<?php if(isset($_GET['saved'])): ?><p>Staff saved successfully.</p><?php endif; ?>
<form method="post" action="?page=staff-save" id="staffForm">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="ogUsername" value="<?=h($id)?>">
<fieldset><legend>Staff information</legend><div class="fields">
<?php foreach($fields as $key=>[$label,$len,$required]): ?>
<label><?=h($label)?><?=$required?' *':''?><input name="<?=h($key)?>" type="text" maxLength="<?= $len ?>" value="<?= h($s[$key] ?? '') ?>" <?= $required ? 'required' : '' ?> <?= $key === 'username' && $id !== '' ? 'readonly' : '' ?>></label>
<?php endforeach; ?>
<label> Password
<input type="password"
	name="password"
	minlength="12"
	autocomplete="new-password"
	<?= $id === '' ? 'required' : '' ?>> </label>
<label> Confirm Password
<input type="password"
	name="confirmPassword"
	autocomplete="new-password"
	<?= $id === '' ? 'required' : '' ?>> </label>
<label> Role
<select name="role">
	<option value="staff"
	<?= ($s['role'] ?? 'staff') === 'staff' ? 'selected' : '' ?>>	Staff </option>
	<option value="admin"
	<?= ($s['role'] ?? '') === 'admin' ? 'selected' : '' ?>>	Admin </option>
</select>
</label>
<label> Status
<select name="active">
	<option value="1"
	<?= (int)($s['active'] ?? 1) === 1 ? 'selected' : '' ?>>	Active </option>
	<option value="0"
	<?= (int)($s['active'] ?? 1) === 0 ? 'selected' : '' ?>> 
	Inactive </option>
</select>
</label> </div> </fieldset>
<button type="submit"> Save Staff</button>
<a href="?page=staff">Cancel</a>
</form>