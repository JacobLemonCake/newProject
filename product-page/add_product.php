<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    // Handle image upload
    $imageName = $_FILES['image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($imageName);

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

    // Insert to DB
    $stmt = $conn->prepare("INSERT INTO products (name, price, quantity, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdis", $name, $price, $quantity, $imageName);
    $stmt->execute();

    header("Location: index.php");
}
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
    <link rel="stylesheet" media="screen and (min-width:300px)" href="../Websites/Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="../Websites/Laptop.css">
    <title>Admin Page</title>
    <style>
        .header-container {
            position: fixed;
            z-index: 10;
        }
    </style>
</head>
<body>
<div class="main-container-admin">
    <?php include '../Websites/navbar.php'; ?>

        <div class="admin-container">
            <?php include '../Websites/sideNavbarAdmin.php'; ?>

            <div class="admin-body-container">
                <div class="admin-body">
                    <div class="add-product-container">
                        <div class="add-product-card">
                            <h1>Add New Product</h1>
                            <form class="add-product" action="add_product.php" method="POST" enctype="multipart/form-data">
                                <label>Product Name:</label><br>
                                <input type="text" name="name" required><br><br>

                                <label>Price (₱):</label><br>
                                <input type="number" step="0.01" name="price" required><br><br>

                                <label>Quantity:</label><br>
                                <input type="number" name="quantity" required><br><br>

                                <label>Image:</label><br>
                                <input type="file" name="image" accept="image/*" required><br><br>

                                <button type="submit">Add Product</button>
                            </form>

                            <br>
                            <a href="index.php"><-Back to Inventory</a>
                        <div>
                    </div>
                </div>
            </div>
        </div>
</div>
</body>
</html>