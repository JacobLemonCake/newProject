<?php
session_start();

if (!isset($_SESSION["userid"])) {
    header("Location: ../Websites/login.php");
    exit();
}

$userId = $_SESSION["userid"];
$orderId = intval($_POST["order_id"]);

$conn = new mysqli("localhost", "root", "", "inventory_db");

// get order items
$sql = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
$sql->bind_param("i", $orderId);
$sql->execute();
$res = $sql->get_result();

while ($row = $res->fetch_assoc()) {
    $pid = $row["product_id"];
    $qty = $row["quantity"];

    // insert into cart
    $cart = $conn->prepare("
        INSERT INTO cart (user_id, product_id, quantity)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)
    ");
    $cart->bind_param("iii", $userId, $pid, $qty);
    $cart->execute();
}

header("Location: ../Websites/cart.php");
exit();
?>