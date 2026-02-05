<?php
include '../product-page/db.php';
session_start();

$user_id = $_SESSION['userid'];
$cart_id = $_POST['cart_id'];
$quantity = $_POST['quantity'];

$stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
$stmt->bind_param("iii", $quantity, $cart_id, $user_id);
$stmt->execute();