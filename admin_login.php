<?php
require_once __DIR__ . '/database.php';
api_require_post();
$username=strtolower(api_post('email'));$password=(string)($_POST['password']??'');
if($username===''||$password==='')api_json(['ok'=>false,'message'=>'Enter your administrator credentials.'],422);
try{$db=db_connect();$stmt=$db->prepare('SELECT id,username,password_hash,full_name,role FROM admin_users WHERE username=? LIMIT 1');$stmt->bind_param('s',$username);$stmt->execute();$admin=$stmt->get_result()->fetch_assoc();if(!$admin||!password_verify($password,$admin['password_hash']))api_json(['ok'=>false,'message'=>'Invalid administrator credentials.'],401);session_regenerate_id(true);$_SESSION['admin_id']=(int)$admin['id'];$_SESSION['admin_name']=$admin['full_name'];$_SESSION['admin_role']=$admin['role'];log_activity('admin_login','Administrator signed in');api_json(['ok'=>true,'redirect'=>'Actvity_Overview.php']);}catch(Throwable $e){api_json(['ok'=>false,'message'=>'Unable to log in.'],500);}
