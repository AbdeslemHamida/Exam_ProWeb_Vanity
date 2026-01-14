<?php
session_start();
require_once '../includes/functions.php';

$product_id = $_POST['product_id'];
addToCart($product_id);
echo 'success';
?>