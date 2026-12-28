<?php
require_once __DIR__ . '/database.php';
api_require_post();
$name=api_post('fullName');$email=strtolower(api_post('email'));$phone=api_post('phone');$subject=api_post('subject');$message=api_post('message');
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$subject===''||strlen($message)<10)api_json(['ok'=>false,'message'=>'Complete the contact form correctly.'],422);
try{$db=db_connect();$stmt=$db->prepare("INSERT INTO messages(full_name,email,phone,subject,message,status) VALUES(?,?,?,?,?,'Unread')");$stmt->bind_param('sssss',$name,$email,$phone,$subject,$message);$stmt->execute();$id=(int)$stmt->insert_id;log_activity('contact_message_sent','New Contact Us inquiry #'.$id.' from '.$name.': '.$subject);api_json(['ok'=>true,'message'=>'Message sent successfully.']);}catch(Throwable $e){api_json(['ok'=>false,'message'=>'Unable to save the message.'],500);}
