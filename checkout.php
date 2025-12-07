<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){ header('Location: cart.php'); exit; }
$ids = array_map(function($c){return intval($c['plan_id']);}, $cart);
$idlist = implode(',',$ids);
$res = $conn->query('SELECT * FROM plans WHERE id IN ('.$idlist.')');
$plans = [];
while($r=$res->fetch_assoc()) $plans[$r['id']]=$r;
$total = 0;
foreach($cart as $c) $total += $plans[$c['plan_id']]['price']*$c['qty'];
// create order
$stmt = $conn->prepare('INSERT INTO orders (user_id,total,status) VALUES (?,?,?)');
$status='pending';
$stmt->bind_param('ids', $_SESSION['user_id'], $total, $status);
$stmt->execute();
$order_id = $stmt->insert_id;
foreach($cart as $c){
  $pid = intval($c['plan_id']);
  $price = $plans[$pid]['price'];
  $qty = intval($c['qty']);
  $s = $conn->prepare('INSERT INTO order_items (order_id,plan_id,price,qty) VALUES (?,?,?,?)');
  $s->bind_param('iidi',$order_id,$pid,$price,$qty);
  $s->execute();
}
// clear cart
unset($_SESSION['cart']);
// redirect to Discord (dummy payment)
header('Location: https://discord.gg/ny2JkxT4dP');
exit;
?>