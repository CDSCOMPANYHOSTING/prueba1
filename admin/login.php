<?php
session_start();
include '../db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=$conn->real_escape_string($_POST['email']);
  $res=$conn->query("SELECT id,password,name FROM admins WHERE email='$email'");
  if($res && $res->num_rows){
    $r=$res->fetch_assoc();
    if(password_verify($_POST['password'],$r['password'])){
      $_SESSION['admin_id']=$r['id'];
      header('Location: panel.php'); exit;
    } else $msg='Credenciales incorrectas';
  } else $msg='Admin no encontrado';
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="../style.css"></head><body>
<div class="auth"><h2>Admin - Ingresar</h2><?php if($msg) echo '<p class="error">'.htmlspecialchars($msg).'</p>'; ?>
<form method="POST"><input name="email" placeholder="Email" required><br><input name="password" type="password" placeholder="Contraseña" required><br><button>Entrar</button></form></div></body></html>