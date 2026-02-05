<?php
session_start();
include 'db.php';

// ✅ Check if user is logged in
if (!isset($_SESSION['userid'])) {
    echo "<script>
            alert('Please log in first!');
            window.location.href = '../Websites/SignIn.php';
          </script>";
    exit();
}

$user_id = $_SESSION['userid']; // Logged-in user's ID

if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Check if product already in user's cart
    $check = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Product already exists — increase quantity
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $update->bind_param("ii", $user_id, $product_id);
        $update->execute();
        $update->close();
    } else {
        // New product — insert into cart
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $product_id, $quantity);
        $insert->execute();
        $insert->close();
    }

    $check->close();

    // ✅ Redirect back to the shop page after adding
    header("Location: ../Websites/shop.php?added=1");
    exit();
}
?>