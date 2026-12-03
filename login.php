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
<h1>Staff Login</h1>
<form action="/index.php" method="post">
    <div class="container">
      <label for="username"><b>Username</b></label>
      <input type="text" id="username" placeholder="Enter Username" name="username" required>
      <label for="password"><b>Password</b></label>
      <input type="password" id="password" placeholder="Enter Password" name="password" required>
	<input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>" >	
      <button type="submit">Login</button>
      <p><?= h($message) ?></p>
    </div>
</form>
