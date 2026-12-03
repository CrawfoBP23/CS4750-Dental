<?php
if (!defined('APP_ACCESS')) {
    http_response_code(403);
    exit('Access denied');
}
function authenticate($username, $password): bool {
	$stmt = db()->prepare("SELECT * FROM Staff WHERE username = ? AND active = TRUE");
	$stmt->execute([$username]);
	$staff = $stmt->fetch();
	if ($staff && password_verify($password, $staff['password_hash'])) {
	session_regenerate_id(true);
	$_SESSION['user_id'] = $staff['username'];
	$_SESSION['role'] = $staff['role'];
	$_SESSION['csrf'] = bin2hex(random_bytes(32));
	return true;
	}
	return false;
}
function isAdmin(): bool {
	if (empty($_SESSION['user_id'])) {
		return false;
	}
	$stmt = db()->prepare("SELECT role FROM Staff WHERE username = ? AND active = TRUE");
	$stmt->execute([$_SESSION['user_id']]);
	return $stmt->fetchColumn() === 'admin';
}
function isLoggedIn(): bool{
	if (empty($_SESSION['user_id'])) {
		return false;
	}
	$stmt = db()->prepare("SELECT username FROM Staff WHERE username = ? AND active = TRUE");
	$stmt->execute([$_SESSION['user_id']]);
	return $stmt->fetchColumn() !== false;
}