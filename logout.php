<?php
if (!defined('APP_ACCESS')) {
    http_response_code(403);
    exit('Access denied');
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	if (empty($_SESSION['csrf']) || !is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])){ 
	http_response_code(403);	
	exit("Invalid request");
	} else {
		session_unset();
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
		session_destroy();
		header("Location: index.php");
		exit();
	}
} else {
	exit("Invalid request");
}