<?php
if (!defined('APP_ACCESS')) {
    http_response_code(403);
    exit('Access denied');
}
if ($_SERVER['REQUEST_METHOD']!=='POST') {
    http_response_code(405);
    exit;
}
if (empty($_SESSION['csrf']) || !is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf'])) {
    http_response_code(403);
    exit('Invalid request.');
}
if (!isAdmin()){
	http_response_code(403);
	exit("Access denied");
}
function val($source,$key,$max,$required=false) {
 $v=$source[$key]??''; 
 if(!is_string($v)) {
    throw new InvalidArgumentException('Invalid field.');
 }
 $v=trim($v); 
 if(($required&&$v==='')||mb_strlen($v)>$max) {
    throw new InvalidArgumentException('Check field: '.$key);
 }
 return $v===''?null:$v;
}
try {
 $id= val($_POST,'ogUsername', 50);
 $username = val($_POST,'username', 50, true);
 $limits=['firstName'=>40,'lastName'=>40];
 $data=[];
 foreach($limits as $k=>$max) $data[$k]=val($_POST,$k,$max, true);
 $role = $_POST['role'] ?? '';
 $active = $_POST['active'] ?? '';
 if (!in_array($role, ['admin', 'staff'], true)) {
	throw new InvalidArgumentException('Invalid role.');
 }
 if (!in_array($active, ['0', '1'], true)) {
	throw new InvalidArgumentException('Invalid status.');
 }
 $data['role'] = $role;
 $data['active'] = (int) $active;
 $password = $_POST['password'] ?? '';
 $confirmPassword = $_POST['confirmPassword'] ?? '';
 if (!is_string($password) || !is_string($confirmPassword)) {
	throw new InvalidArgumentException('Invalid password.');
 }
 if ($id === null || $password !== '' || $confirmPassword !== ''){
    if (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")){
        throw new InvalidArgumentException("Passwords doesn't meet length requirement.");
    }
 }
 if($password !== $confirmPassword){
	throw new InvalidArgumentException("Passwords don't match.");
 }
// Changed it so that it doesn't save a blank password- if admin were to edit a staff member, their old password would be replaced with a hash of an empty string, which would lock them out of their account
 if ($password !== '') {
    $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
}
 $pdo=db();$pdo->beginTransaction();
 if($id !== null){
    if ($username !== $id){
        throw new InvalidArgumentException("Username can't change.");
    } 
    $existing = query('SELECT username FROM Staff WHERE username=? FOR UPDATE',[$id])->fetch();
    if (!$existing){
        throw new InvalidArgumentException('Staff not found.');
    } 
    if ($existing['username'] === $_SESSION['user_id'] && ($role !== 'admin' || $active !== '1')){
        throw new InvalidArgumentException("Can't disable or demote your own account.");
    } 
    $cols = array_keys($data);
    query('UPDATE Staff SET '.implode(',',array_map(fn($k)=>"$k=?",$cols)).' WHERE username=?',[...array_values($data),$id]);
 } else {
    $data['username'] = $username; 
    $cols = array_keys($data); 
    query('INSERT INTO Staff ('.implode(',',$cols).') VALUES ('.implode(',',array_fill(0,count($cols),'?')).')',array_values($data));
 }
 $pdo->commit();header('Location: ?page=staff&saved=1',true,303);
 exit;
}catch(Throwable $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();http_response_code($e instanceof InvalidArgumentException?422:500);echo '<p>'.h($e instanceof InvalidArgumentException?$e->getMessage():'Unable to save staff. No changes were committed.').'</p><p><a href="?page=staff">Return to staff</a></p>';}   
