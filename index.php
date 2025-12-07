<?php
session_start();
include 'db.php';

// fetch plans
$plans = [];
$res = $conn->query('SELECT * FROM plans');
while($r = $res->fetch_assoc()) $plans[] = $r;

$user = null;
if(isset($_SESSION['user_id'])){
  $uid = intval($_SESSION['user_id']);
  $q = $conn->query("SELECT id,name,email FROM users WHERE id=$uid");
  if($q && $q->num_rows) $user = $q->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>CDS Company Hosting - Planes</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>CDS COMPANY HOSTING</h1>
  <div class="nav">
    <?php if($user): ?>
      Bienvenido <?php echo htmlspecialchars($user['name']); ?> | <a href="logout.php">Salir</a> | <a href="cart.php">Carrito</a>
    <?php else: ?>
      <a href="login.php">Ingresar</a> | <a href="register.php">Registrarse</a>
    <?php endif; ?>
  </div>
</header>

<main>
  <section class="hero">
    <h2>Hosting con rendimiento profesional y soporte activo</h2>
    <p>Panel Pterodactyl · Protección Anti-DDoS · Soporte Técnico Activo</p>
  </section>

  <section class="plans">
    <?php foreach($plans as $p): ?>
      <div class="plan">
        <h3><?php echo htmlspecialchars($p['title']); ?></h3>
        <p><?php echo htmlspecialchars($p['description']); ?></p>
        <div class="price">$<?php echo number_format($p['price'],2); ?></div>
        <form method="POST" action="add_to_cart.php">
          <input type="hidden" name="plan_id" value="<?php echo $p['id']; ?>">
          <button type="submit">Comprar</button>
        </form>
      </div>
    <?php endforeach; ?>
  </section>
</main>

<footer>
  <p>© CDS Company Hosting</p>
</footer>
</body>
</html>
