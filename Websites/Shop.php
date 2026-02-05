<!-- first -->
<!-- second -->
<?php
include '../product-page/db.php';

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC");
    $searchTerm = "%$search%";
    $stmt->bind_param("s", $searchTerm);
} else {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
}
$stmt->execute();
$result = $stmt->get_result();

// === FETCH PRODUCTS WITH TOTAL SOLD COUNT ===
$query = "
    SELECT 
        p.*, 
        IFNULL(SUM(oi.quantity), 0) AS total_sold
    FROM products p
    LEFT JOIN order_items oi ON p.id = oi.product_id
    GROUP BY p.id
";

// ======== SEARCH FEATURE ========
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    // Use LIKE for partial matching
    $query = $conn->prepare("SELECT p.*, 
        COALESCE(SUM(oi.quantity), 0) AS total_sold
        FROM products p
        LEFT JOIN order_items oi ON p.id = oi.product_id
        WHERE p.name LIKE CONCAT('%', ?, '%')
        GROUP BY p.id
        ORDER BY p.name ASC");
    $query->bind_param("s", $search);
} else {
    // Default: show all products
    $query = $conn->prepare("SELECT p.*, 
        COALESCE(SUM(oi.quantity), 0) AS total_sold
        FROM products p
        LEFT JOIN order_items oi ON p.id = oi.product_id
        GROUP BY p.id
        ORDER BY p.name ASC");
}
$query->execute();
$result = $query->get_result();

session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" media="screen and (min-width:300px)" href="Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="Laptop.css">
    <title>Shop</title>
    <style>
        .footer {
            margin-top: 5em;
        }
        .header-container {
            position: fixed;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="body-shop">
            <?php include '../Websites/navbar.php'; ?>

            <div class="shop-container">
                <img src="../Images/shop-header.png" alt="shop-featured-pic">

                <h1>Parols</h1>
                <!-- search bar -->
                <form class="search-bar-shop" method="GET" action="Shop.php">
                    <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit"></button>
                </form>

                <div class="products-container">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="products">
                            <a href="../product-page/product_details.php?id=<?= $row['id'] ?>">
                                <img src="../product-page/uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                                <div class="text-product">
                                    <h1><?= htmlspecialchars($row['name']) ?></h1>
                                    <p>₱<?= number_format($row['price'], 2) ?></p>
                                </div>
                            </a>
                            <hr>
                            <div class="sold-cart">
                                <p><?= $row['total_sold'] ?> sold</p>
                                <form method="POST" action="../product-page/add_to_cart.php">
                                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                    <button class="add-to-cart-btn" type="submit" name="add_to_cart">
                                        <img src="../Images/cart-brown.png" alt="Cart">
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    
                </div>
            </div>


            <div class="footer">
                <img src="../Images/Logo.png" alt="logo">
                <p>
                <img src="../Images/time-icon.png" alt="time-icon"> 8:00 AM to 5:00 PM | Monday to Sunday<br>
                <img src="../Images/location-icon.png" alt="location-icon"> 1142 11th Avenue, Unisite Subdivision, Del Pilar, San Fernando <br>
                <img src="../Images/contact-icon.png" alt="contact-icon">  Contact 0917 872 1079 | (02) 7217 3564
                </p>
                <a href="https://www.facebook.com/RolrensLantern"></a> 
                <p>Copyright © 2025 RolRen's Lantern and General Merchandise</p>
            </div>
        </div>
    </div>
</body>
</html>