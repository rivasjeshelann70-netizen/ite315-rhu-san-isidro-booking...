<?php
require_once __DIR__ . '/../includes/db.php';
if(isset($_SESSION['admin_id'])){log_activity('admin_logout','Administrator signed out');unset($_SESSION['admin_id'],$_SESSION['admin_name'],$_SESSION['admin_role']);}
if(isset($_SESSION['user_id'])){log_activity('logout','User signed out',(int)$_SESSION['user_id']);unset($_SESSION['user_id'],$_SESSION['user_name']);}
session_regenerate_id(true);
header('Location: ../index.php');
exit;
