<?php
session_start();
require_once '../includes/functions.php';

$cart_id = $_POST['cart_id'];
removeFromCart($cart_id);

echo json_encode(['success' => true]);
?>