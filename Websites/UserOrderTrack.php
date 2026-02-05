<!-- 11 -->
<?php 
session_start();

if (!isset($_SESSION["userid"])) {
    header("Location: ../Websites/SignUp.php");
    exit();
}

$userId = $_SESSION["userid"];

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
    "Canceled"    => "pcprocess1.png"
];

// phone PICK-UP
$phoneImagesPU = [
    "Pending"   => "process1pu.png",
    "Ready"     => "process2pu.png",
    "Completed" => "process3pu.png",
    "Canceled"    => "pcprocess1.png"
];

// pc images
$pcImages = [
    "Pending"     => "pcprocess1.png",
    "Ready"       => "pcprocess2.png",
    "Delivering"  => "pcprocess3.png",
    "Completed"   => "pcprocess4.png",
    "Canceled"    => "pcprocess1.png"
];

// pc PICK-UP
$pcImagesPU = [
    "Pending"   => "pcprocesspu1.png",
    "Ready"     => "pcprocesspu2.png",
    "Completed" => "pcprocesspu3.png",
    "Canceled"    => "pcprocess1.png"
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" media="screen and (min-width:300px)" href="Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="Laptop.css">
    <title>Order Tracking</title>
    <style>
        @media (min-width:1023px) {
            body {
                background-color: #F5F5F5;
            }
        }
    </style>
</head>
<body>

<?php include '../Websites/navbar.php'; ?>
<img class="pPage-bg-1" src="../Images/AboutParol.png" alt="">
<img class="pPage-bg-2" src="../Images/AboutParol.png" alt="">
<img class="pPage-bg-3" src="../Images/parol-design2.png" alt="">
<img class="pPage-bg-4" src="../Images/AboutParol.png" alt="">



<div class="order-track-container">
    <div class="order-track-con2">

        <div class="ot-card-1">
            <div class="order-track-top">
                <img src="../Images/Cart-blue.png" alt="">
                <p>Order ID: <b>#<?php echo $order["order_id"]; ?></b></p>
                <p style="font-weight: bold;">Estimated Arrival</p>
                <p><?php echo date("M d, Y", strtotime($order["order_date"] . " + 3 days")); ?></p>
            </div>

            <h3>Order Timeline</h3>

            <!-- MOBILE -->
            <img class="track-order-img" src="../Images/<?php echo $phoneImg; ?>" alt="">
            
            <!-- DESKTOP -->
            <img class="track-order-img-pc" src="../Images/<?php echo $pcImg; ?>" alt="">
        </div>

        <img class="divider-lights" src="../Images/lights-h.png" alt="">

        <div class="ot-card-2">
            <div class="order-cus-info">
                <h4 style="margin-top: 1em;">Customer Information</h4>
                <p><?php echo $order["user_fname"] . " " . $order["user_lname"]; ?></p>
                <p><?php echo $order["phone"]; ?></p>
                <p><?php echo $order["address"]; ?></p>
            </div>

            <div class="pro-con">
                <?php while ($row = $items->fetch_assoc()) { ?>
                    <div class="or-parol-con">
                        <img src="../Parols/<?php echo $row["image"]; ?>" alt="">
                        <div>
                            <p><?php echo $row["product_name"]; ?></p>
                            <p><?php echo $row["quantity"]; ?>x</p>
                        </div>
                        <p>₱<?php echo number_format($row["subtotal"], 2); ?></p>
                    </div>
                <?php } ?>

                <div class="or-text"><p>Merchandise Subtotal</p><p>₱<?php echo number_format($order["total"] - 50, 2); ?></p></div>
                <div class="or-text"><p>Delivery Fee</p><p>₱50</p></div>
                <div class="or-text"><p>Order Total</p><p>₱<?php echo number_format($order["total"], 2); ?></p></div>
                <div class="or-text"><p>Payment Method</p><p><?php echo $order["payment_method"]; ?></p></div>

                <!-- Buy Again -->
                <form method="post" action="BuyAgain.php">
                    <input type="hidden" name="order_id" value="<?php echo $orderId; ?>">
                    <button class="b-again">Buy again</button>
                </form>

            </div>
        </div>
    </div>
</div>


<!-- Footer -->
<div class="footer">
    <img src="../Images/Logo.png" alt="logo">
    <p>
        <img src="../Images/time-icon.png"> 8:00 AM to 5:00 PM | Monday to Sunday<br>
        <img src="../Images/location-icon.png"> 1142 11th Avenue, Del Pilar, San Fernando<br>
        <img src="../Images/contact-icon.png"> Contact 0917 872 1079 | (02) 7217 3564
    </p>
    <p>Copyright © 2025 RolRen's Lantern</p>
</div>
</body>
</html>