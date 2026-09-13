<?php
session_start(); require_once 'config/database.php';
if(isset($_SESSION['user_id'])) { header('Location:index.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 $e=mysqli_real_escape_string($conn,$email);
 $r=mysqli_query($conn,"SELECT * FROM users WHERE email='$e' LIMIT 1"); $u=$r?mysqli_fetch_assoc($r):null;
 if($u && password_verify($pass,$u['password'])) { $_SESSION['user_id']=$u['id']; $_SESSION['name']=$u['name']; $_SESSION['role']=$u['role']; header('Location:index.php'); exit; }
 $error='Invalid email or password.';
}
$pageTitle='Login'; include 'includes/header.php';
?>
<section class="auth section"><div class="form card"><h1>Login</h1><?php if(isset($_GET['registered'])):?><div class="alert success">Registration successful. Please login.</div><?php endif;?><?php if($error):?><div class="alert error"><?=$error?></div><?php endif;?>
<form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn">Login</button></form><p>New user? <a href="register.php">Create account</a></p></div></section>
<?php include 'includes/footer.php'; ?>