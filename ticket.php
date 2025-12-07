<?php
session_start();
include 'db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
  $subject = $conn->real_escape_string($_POST['subject']);
  $message = $conn->real_escape_string($_POST['message']);
  $uid = $_SESSION['user_id'];
  $conn->query("INSERT INTO tickets (user_id,subject,message) VALUES ($uid,'$subject','$message')");
  $msg='Ticket creado';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Soporte - Crear ticket</title><link rel="stylesheet" href="style.css"></head><body>
<div class="auth">
<h2>Crear Ticket</h2>
<?php if($msg) echo '<p>'.htmlspecialchars($msg).'</p>'; ?>
<form method="POST">
<input name="subject" placeholder="Asunto" required><br>
<textarea name="message" placeholder="Describe el problema" required></textarea><br>
<button>Enviar</button>
</form>
<p><a href="index.php">Volver</a></p>
</div></body></html>