<?php
include 'db.php';

// Fetch product info
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found!");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $oldImage = $product['image'];

    // Image upload (optional)
    if (!empty($_FILES['image']['name'])) {
        $newImage = $_FILES['image']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($newImage);

        // Create uploads folder if missing
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

        // Delete old image if exists
        if (file_exists("uploads/" . $oldImage)) {
            unlink("uploads/" . $oldImage);
        }
    } else {
        $newImage = $oldImage; // keep the old image
    }

    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, quantity = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sdisi", $name, $price, $quantity, $newImage, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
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
                            <h1>Edit Product</h1>

                            <form class="edit-product" method="POST" enctype="multipart/form-data">
                                <label>Product Name:</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

                                <label>Price (₱):</label>
                                <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

                                <label>Quantity:</label>
                                <input type="number" name="quantity" value="<?= htmlspecialchars($product['quantity']) ?>" required>

                                <label>Current Image:</label><br>
                                <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="Product Image">

                                <label>Change Image (optional):</label>
                                <input type="file" name="image" accept="image/*">

                                <button type="submit">Save Changes</button>
                                <a href="index.php">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>

</body>
</html>