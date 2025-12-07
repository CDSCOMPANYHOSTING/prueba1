<?php
session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $pid = intval($_POST['plan_id']);
  if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
  // increase qty if exists
  $found = false;
  foreach($_SESSION['cart'] as &$it){
    if($it['plan_id']==$pid){ $it['qty']++; $found=true; break; }
  }
  unset($it);
  if(!$found) $_SESSION['cart'][] = ['plan_id'=>$pid,'qty'=>1];
}
header('Location: cart.php');
?>