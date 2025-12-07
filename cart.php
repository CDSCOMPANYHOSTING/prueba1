<?php
session_start();
include 'db.php';
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0.0;
if($cart){
  $ids = array_map(function($c){return intval($c['plan_id']);}, $cart);
  $idlist = implode(',',$ids);
  if($idlist){
    $res = $conn->query('SELECT * FROM plans WHERE id IN ('.$idlist.')');
    $plans = [];
    while($r=$res->fetch_assoc()) $plans[$r['id']]=$r;
    foreach($cart as $c){
      $p = $plans[$c['plan_id']];
      $sub = $p['price']*$c['qty'];
      $total += $sub;
      $items[] = ['plan'=>$p,'qty'=>$c['qty'],'sub'=>$sub];
    }
  }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Carrito</title><link rel="stylesheet" href="style.css"></head><body>
<div class="cart">
<h2>Carrito</h2>
<?php if(empty($items)) echo '<p>Carrito vacío</p>'; else { ?>
<table border="1" cellpadding="6"><tr><th>Plan</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>
<?php foreach($items as $it): ?>
<tr>
<td><?php echo htmlspecialchars($it['plan']['title']); ?></td>
<td><?php echo number_format($it['plan']['price'],2); ?></td>
<td><?php echo intval($it['qty']); ?></td>
<td><?php echo number_format($it['sub'],2); ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Total: $<?php echo number_format($total,2); ?></p>
<form method="POST" action="checkout.php"><button>Proceder a pagar</button></form>
<?php } ?>
<p><a href="index.php">Continuar comprando</a></p>
</div>
</body></html>