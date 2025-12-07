<?php
session_start();
include 'db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=$conn->real_escape_string($_POST['email']);
  $res=$conn->query("SELECT id,password,name FROM users WHERE email='$email'");
  if($res && $res->num_rows){
    $r=$res->fetch_assoc();
    if(password_verify($_POST['password'],$r['password'])){
      $_SESSION['user_id']=$r['id'];
      header('Location:index.php'); exit;
    } else $msg='Credenciales incorrectas';
  } else $msg='Usuario no encontrado';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Ingresar</title><link rel="stylesheet" href="style.css"></head><body>
<div class="auth">
<h2>Ingresar</h2>
<?php if($msg) echo '<p class="error">'.htmlspecialchars($msg).'</p>'; ?>
<form method="POST">
<input name="email" type="email" placeholder="Correo" required><br>
<input name="password" type="password" placeholder="Contraseña" required><br>
<button>Entrar</button>
</form>
<p><a href="register.php">Crear cuenta</a></p>
</div></body></html>