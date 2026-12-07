<?php
if (!defined('APP_ACCESS')) {
    http_response_code(403);
    exit('Access denied');
}
require_once __DIR__.'/auth.php';
$message = "";
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$username = $_POST['username'] ?? '';
	$password = $_POST['password'] ?? '';
	if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])){ 
		$message = "Invalid request";
	}elseif (authenticate($username, $password)){
		header("Location: index.php");
		exit();
	}else { 
		$message = "Incorrect username or password";
	}

} ?>
<?php require_once __DIR__.'/ui-icons.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Staff login | Dental Practice</title><?php require __DIR__.'/ui-style.php'; ?></head><body class="login-screen"><main class="login-card"><div class="brand"><?=ui_icon('tooth')?><span><strong>Dental Practice</strong><small>Management workspace</small></span></div><h1>Staff login</h1><p class="subtitle">Sign in to access the practice workspace.</p>
<form action="index.php" method="post">
    <div class="container">
      <label for="username"><b>Username</b></label>
      <input type="text" id="username" placeholder="Enter Username" name="username" required>
      <label for="password"><b>Password</b></label>
      <input type="password" id="password" placeholder="Enter Password" name="password" required>
	<input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>" >	
      <button type="submit">Login</button>
      <p class="error" role="alert"><?= h($message) ?></p>
    </div>
</form>

</main></body></html>
