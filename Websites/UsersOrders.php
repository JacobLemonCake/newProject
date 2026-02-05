<!-- firts -->
<!-- second -->
<!-- third --> 
 <!-- 444 -->
<?php
session_start();
include '../product-page/db.php';

// Redirect if not logged in
if (!isset($_SESSION["userid"])) {
    header("location: ../Websites/SignIn.php");
    exit();
}

$user_id = $_SESSION["userid"];

// ===== FETCH USER ORDERS =====
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'All';

if ($statusFilter === "All") {
    $order_sql = $conn->prepare("
        SELECT * FROM orders 
        WHERE user_id = ? 
        ORDER BY order_date DESC
    ");
    $order_sql->bind_param("i", $user_id);
} else {
    $order_sql = $conn->prepare("
        SELECT * FROM orders 
        WHERE user_id = ? AND status = ?
        ORDER BY order_date DESC
    ");
    $order_sql->bind_param("is", $user_id, $statusFilter);
}

$order_sql->execute();
$order_result = $order_sql->get_result();

// Function to fetch items inside each order
function getOrderItems($conn, $order_id) {
    $sql = $conn->prepare("
        SELECT 
            oi.*, 
            p.image AS product_image 
        FROM inventory_db.order_items oi
        JOIN inventory_db.products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $sql->bind_param("i", $order_id);
    $sql->execute();
    return $sql->get_result();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" media="screen and (min-width:300px)" href="Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="Laptop.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .footer {
            margin-top: 5em;
        }
    </style>
</head>
<body>

<?php include '../Websites/navbar.php'; ?>

<div class="users-main-container" style="display:flex; justify-content:center;">
    <div class="users-body-2">

        <!-- Dropdown menu -->
        <div class="dropdown menu">
            <button class="btn dropdown-toggle menu-popup" style="left:6%" type="button" data-bs-toggle="dropdown"></button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="../Websites/UsersProfile.php">Profile</a></li>
                <li><a class="dropdown-item active" href="../Websites/UsersOrders.php">Orders</a></li>
                <li><a class="dropdown-item" href="../includes/logout.inc.php">Logout</a></li>
            </ul>
        </div>

        <!-- Desktop menu -->
        <div class="users-menu">
            <a href="../Websites/UsersProfile.php">Profile</a>
            <a class="active" href="../Websites/UsersOrders.php">Order History</a>
            <a href="../includes/logout.inc.php">Logout</a>
        </div>

        <h2 class="user-head">Purchases & History</h2>

        <!-- Category Tabs (you handle CSS) -->
        <div class="orders-con">
            <a href="?status=All">
                <button class="<?= ($statusFilter == 'All' ? 'active' : '') ?>">All</button>
            </a>

            <a href="?status=Ready">
                <button class="<?= ($statusFilter == 'Ready' ? 'active' : '') ?>">For Pick-Up</button>
            </a>

            <a href="?status=Delivering">
                <button class="<?= ($statusFilter == 'Delivering' ? 'active' : '') ?>">Out for delivery</button>
            </a>

            <a href="?status=Completed">
                <button class="<?= ($statusFilter == 'Completed' ? 'active' : '') ?>">Completed</button>
            </a>

            <a href="?status=Canceled">
                <button class="<?= ($statusFilter == 'Canceled' ? 'active' : '') ?>">Canceled</button>
            </a>
        </div>

        <div class="orders-con-pc">
            <a href="?status=All">
                <button class="<?= ($statusFilter == 'All' ? 'active' : '') ?>">All</button>
            </a>
            <a href="?status=Ready">
                <button class="<?= ($statusFilter == 'Ready' ? 'active' : '') ?>">For Pick-Up</button>
            </a>
            <a href="?status=Delivering">
                <button class="<?= ($statusFilter == 'Delivering' ? 'active' : '') ?>">Out for delivery</button>
            </a>
            <a href="?status=Completed">
                <button class="<?= ($statusFilter == 'Completed' ? 'active' : '') ?>">Completed</button>
            </a>
            <a href="?status=Canceled">
                <button class="<?= ($statusFilter == 'Canceled' ? 'active' : '') ?>">Canceled</button>
            </a>
        </div>


        <div class="order-body-main">

        <?php if ($order_result->num_rows === 0) { ?>
            <p style="text-align:center; margin-top:2em; margin-bottom:30em;">No orders yet.</p>
        <?php } ?>

        <?php while ($order = $order_result->fetch_assoc()): ?>

            <div class="order-body-con">
                <a href="UserOrderTrack.php?id=<?= $order['order_id'] ?>">
                <!-- Order Status -->
                <div class="orders-status-con">
                    <p><?= htmlspecialchars($order['status']) ?></p>
                </div>

                <!-- Fetch items for this order -->
                <?php $items = getOrderItems($conn, $order['order_id']); ?>

                <?php while ($item = $items->fetch_assoc()): ?>
                    <div class="parol-order-con">
                        <img src="../product-page/uploads/<?= htmlspecialchars($item['product_image']) ?>" alt="">
                        <div>
                            <h5><?= htmlspecialchars($item['product_name']) ?></h5>
                            <p>Qty: <?= $item['quantity'] ?>; ₱<?= number_format($item['price'], 2) ?></p>
                        </div>
                        <p>₱<?= number_format($item['subtotal'], 2) ?></p>
                    </div>
                <?php endwhile; ?>

                <!-- Order Total + Buy Again -->
                </a>
                <div class="order-total">
                    <p>Order Total: ₱<?= number_format($order['total'], 2) ?></p>
                    <a href="../Websites/Shop.php"><button>Buy Again</button></a>
                </div>

            </div>

        <?php endwhile; ?>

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