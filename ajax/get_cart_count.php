<?php
session_start();
require_once '../includes/functions.php';

$result = getCartItems();
$count = 0;
while ($row = $result->fetch_assoc()) {
    $count += $row['quantity'];
}
echo $count;
?>