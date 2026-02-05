<?php 
session_start();

if (!isset($_SESSION["users_id"])) {
    header("Location: ../Websites/login.php");
    exit();
}

$userId = $_SESSION["users_id"];

// ================== DB CONNECTIONS ==================
$conn1 = new mysqli("localhost", "root", "", "ooplogin");      // USERS
$conn2 = new mysqli("localhost", "root", "", "inventory_db"); // ORDERS + PRODUCTS

if ($conn1->connect_error || $conn2->connect_error) {
    die("Database connection error");
}

// ======= Get Order ID =======
$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($orderId <= 0) {
    die("Invalid order ID.");
}

// ========= GET ORDER ==========
$orderSql = $conn2->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$orderSql->bind_param("ii", $orderId, $userId);
$orderSql->execute();
$order = $orderSql->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found.");
}

// ========= GET ORDER ITEMS ==========
$itemSql = $conn2->prepare("
    SELECT oi.*, p.image 
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$itemSql->bind_param("i", $orderId);
$itemSql->execute();
$items = $itemSql->get_result();

// ========= PROCESS STATUS IMAGES ==========

// phone images
$phoneImages = [
    "Pending"     => "process1d.png",
    "Ready"       => "process2d.png",
    "Delivering"  => "process3d.png",
    "Completed"   => "process4d.png",
];

// phone PICK-UP
$phoneImagesPU = [
    "Pending"   => "process1pu.png",
    "Ready"     => "process2pu.png",
    "Completed" => "process3pu.png",
];

// pc images
$pcImages = [
    "Pending"     => "pcprocess1.png",
    "Ready"       => "pcprocess2.png",
    "Delivering"  => "pcprocess3.png",
    "Completed"   => "pcprocess4.png",
];

// pc PICK-UP
$pcImagesPU = [
    "Pending"   => "pcprocesspu1.png",
    "Ready"     => "pcprocesspu2.png",
    "Completed" => "pcprocesspu3.png",
];

$status = $order["status"];
$paymentMethod = strtolower($order["payment_method"]);

// Determine final image
if ($paymentMethod == "pick up") {
    $phoneImg = $phoneImagesPU[$status];
    $pcImg = $pcImagesPU[$status];
} else {
    $phoneImg = $phoneImages[$status];
    $pcImg = $pcImages[$status];
}

?>