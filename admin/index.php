<?php
session_start();
if(($_SESSION['role']??'')!=='admin'){ header('Location:../login.php'); exit; }
header('Location:dashboard.php'); exit;
?>