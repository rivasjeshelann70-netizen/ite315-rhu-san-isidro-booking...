<?php
require_once __DIR__ . '/database.php';
api_require_post();
$email=strtolower(api_post('email'));$password=(string)($_POST['password']??'');
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password==='')api_json(['ok'=>false,'message'=>'Enter a valid email and password.'],422);
try{$db=db_connect();$stmt=$db->prepare('SELECT id,first_name,last_name,password_hash FROM users WHERE email=? LIMIT 1');$stmt->bind_param('s',$email);$stmt->execute();$user=$stmt->get_result()->fetch_assoc();if(!$user||!password_verify($password,$user['password_hash']))api_json(['ok'=>false,'message'=>'Invalid email or password.'],401);session_regenerate_id(true);$_SESSION['user_id']=(int)$user['id'];$_SESSION['user_name']=$user['first_name'].' '.$user['last_name'];log_activity('login','User signed in',(int)$user['id']);api_json(['ok'=>true,'message'=>'Welcome '.$user['first_name'].'!','redirect'=>'home.php']);}catch(Throwable $e){api_json(['ok'=>false,'message'=>'Unable to log in.'],500);}
