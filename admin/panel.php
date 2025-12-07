<?php
session_start();
include '../db.php';
if(!isset($_SESSION['admin_id'])){ header('Location: login.php'); exit; }
// basic stats
$tot = $conn->query('SELECT COUNT(*) as c FROM orders')->fetch_assoc()['c'];
$users = $conn->query('SELECT COUNT(*) as c FROM users')->fetch_assoc()['c'];
$tickets = $conn->query('SELECT COUNT(*) as c FROM tickets')->fetch_assoc()['c'];
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Panel</title><link rel="stylesheet" href="../style.css"></head><body>
<header><h1>Panel de Administración</h1><p><a href="logout.php">Salir</a></p></header>
<main>
  <section style="display:flex;gap:20px">
    <div class="card">Ventas totales: <?php echo $tot; ?></div>
    <div class="card">Usuarios: <?php echo $users; ?></div>
    <div class="card">Tickets: <?php echo $tickets; ?></div>
  </section>
  <section style="margin-top:20px">
    <h2>Órdenes</h2>
    <table border="1" cellpadding="6"><tr><th>ID</th><th>Usuario</th><th>Total</th><th>Estado</th><th>Fecha</th></tr>
    <?php
    $res=$conn->query('SELECT o.*,u.email FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.id DESC');
    while($r=$res->fetch_assoc()){
      echo '<tr><td>'.$r['id'].'</td><td>'.$r['email'].'</td><td>'.$r['total'].'</td><td>'.$r['status'].'</td><td>'.$r['created_at'].'</td></tr>';
    }
    ?>
    </table>
  </section>

  <section style="margin-top:20px">
    <h2>Tickets</h2>
    <table border="1" cellpadding="6"><tr><th>ID</th><th>Usuario</th><th>Asunto</th><th>Estado</th></tr>
    <?php
    $res=$conn->query('SELECT t.*,u.email FROM tickets t LEFT JOIN users u ON u.id=t.user_id ORDER BY t.id DESC');
    while($r=$res->fetch_assoc()){
      echo '<tr><td>'.$r['id'].'</td><td>'.$r['email'].'</td><td>'.$r['subject'].'</td><td>'.$r['status'].'</td></tr>';
    }
    ?>
    </table>
  </section>
</main>
</body></html>