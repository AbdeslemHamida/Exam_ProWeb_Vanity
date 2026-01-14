<?php
session_start();
require_once '../includes/functions.php';

$cart_id = $_POST['cart_id'];
$quantity = $_POST['quantity'];

updateCartQuantity($cart_id, $quantity);

echo json_encode(['success' => true]);
?>