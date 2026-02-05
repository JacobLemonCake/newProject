<?php
session_start();

// ======== DATABASE CONNECTION ========
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_db";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ======== GET PRODUCT BY ID ========
if (!isset($_GET['id'])) {
    die("Product not found.");
}

$product_id = intval($_GET['id']);

$query = $conn->prepare("SELECT * FROM products WHERE id = ?");
$query->bind_param("i", $product_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();
$query->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="animation.js"></script>
    <link rel="stylesheet" media="screen and (min-width:300px)" href="../Websites/Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="../Websites/Laptop.css">
    <title>Product</title>
</head>
<body>
    <img class="pPage-bg-1" src="../Images/AboutParol.png" alt="">
    <img class="pPage-bg-2" src="../Images/AboutParol.png" alt="">
    <img class="pPage-bg-3" src="../Images/parol-design2.png" alt="">
    <img class="pPage-bg-4" src="../Images/parol-design3.png" alt="">
    <div class="productP-container">
        <?php include '../Websites/navbar.php'; ?>
        <div class="the-product-container">
            <div class="product-contents">
                <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                
                <div class="title-contents">
                    <h1><?= htmlspecialchars($product['name']) ?></h1>
                    <hr>
                    <h3>₱<?= number_format($product['price'], 2) ?></h3>
                    

                    <h2>Quantity:</h2>
                    <form method="POST" action="add_to_cart.php">
                        <div class="product-quantity">
                            <button type="button" onclick="updateQty(-1)">-</button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?= $product['quantity'] ?>">
                            <button type="button" onclick="updateQty(1)">+</button>
                            <p><?= $product['quantity'] ?> stocks available</p>
                        </div>

                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="products-add-to-order">
                            <button type="submit" name="add_to_cart">Add to orders</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateQty(change) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value);
            const max = parseInt(input.max);
            const min = parseInt(input.min);
            value += change;
            if (value >= min && value <= max) {
                input.value = value;
            }
        }
    </script>
</body>
</html>