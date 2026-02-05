<?php
include '../product-page/db.php';
session_start();

$user_id = $_SESSION['userid'];
$cart_id = $_POST['cart_id'];

$stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();