<?php
session_start();
include 'db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$conn->real_escape_string($_POST['name']);
  $email=$conn->real_escape_string($_POST['email']);
  $pass=password_hash($_POST['password'], PASSWORD_BCRYPT);
  $q=$conn->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')");
  if($q){ $_SESSION['user_id']=$conn->insert_id; header('Location:index.php'); exit; } else $msg='Error, correo ya registrado o dato inválido';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Registrarse</title><link rel="stylesheet" href="style.css"></head><body>
<div class="auth">
<h2>Registrarse</h2>
<?php if($msg) echo '<p class="error">'.htmlspecialchars($msg).'</p>'; ?>
<form method="POST">
<input name="name" placeholder="Nombre" required><br>
<input name="email" type="email" placeholder="Correo" required><br>
<input name="password" type="password" placeholder="Contraseña" required><br>
<button>Crear cuenta</button>
</form>
<p><a href="login.php">Ya tengo cuenta</a></p>
</div></body></html>