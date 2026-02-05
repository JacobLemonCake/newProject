<!-- first -->
<!-- first -->
<!-- second -->
<!-- third -->
<!-- foruth -->
 <!-- 111 -->
<!-- 22 -->
<?php
session_start();
include 'db.php';

// ======== USER DATA ========
$user_id = $_SESSION["userid"];
$fname = $_SESSION["userfname"];
$lname = $_SESSION["userlname"];
$email = $_SESSION["useremail"];

// ======== FORM DATA ========
$payment = $_POST['payment'];
$notes = $_POST['notes'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$final_total = isset($_POST['final_total']) ? (float)$_POST['final_total'] : 0;
$shipping_fee = isset($_POST['shipping_fee']) ? (float)$_POST['shipping_fee'] : 0;

// Update only empty fields
$updateQuery = $conn->prepare("
    UPDATE ooplogin.users 
    SET 
        users_fname = COALESCE(NULLIF(users_fname, ''), ?),
        users_lname = COALESCE(NULLIF(users_lname, ''), ?),
        users_email = COALESCE(NULLIF(users_email, ''), ?),
        address_line1 = COALESCE(NULLIF(address_line1, ''), ?),
        phone = COALESCE(NULLIF(phone, ''), ?)
    WHERE users_id = ?
");

$updateQuery->bind_param("sssssi", $fname, $lname, $email, $address, $phone, $user_id);
$updateQuery->execute();


// ======== FETCH CART ========
$cartQuery = $conn->prepare("
    SELECT c.product_id, c.quantity, p.price, p.name, p.quantity AS stock
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$cartQuery->bind_param("i", $user_id);
$cartQuery->execute();
$cartResult = $cartQuery->get_result();

// ======== STOCK CHECK ========
$insufficientStock = [];
$total = 0;
$cartItems = [];

while ($row = $cartResult->fetch_assoc()) {
    if ($row['quantity'] > $row['stock']) {
    $needed = $row['quantity'];
    $available = $row['stock'];
    $insufficientStock[] = "{$row['name']} (Requested: {$needed}, Available: {$available})";
    } else {
        $cartItems[] = $row;
        $total += $row['price'] * $row['quantity'];
    }
}

if (!empty($insufficientStock)) {
    echo "<script>alert('The following items do not have enough stock: " . implode(", ", $insufficientStock) . "'); 
    window.location.href='../Websites/Cart.php';</script>";
    exit();
}

if (empty($cartItems)) {
    echo "<script>alert('Your cart is empty or invalid.'); 
    window.location.href='../Websites/Cart.php';</script>";
    exit();
}

// ======== INSERT ORDER ========
$orderStmt = $conn->prepare("
    INSERT INTO orders (user_id, user_fname, user_lname, user_email, total, payment_method, notes, address, phone)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$orderStmt->bind_param("isssdssss", $user_id, $fname, $lname, $email, $final_total, $payment, $notes, $address, $phone);
$orderStmt->execute();
$order_id = $conn->insert_id;
$orderStmt->close();

// ======== INSERT ITEMS + UPDATE STOCK ========
$itemStmt = $conn->prepare("
    INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal)
    VALUES (?, ?, ?, ?, ?, ?)
");
$updateStockStmt = $conn->prepare("
    UPDATE products SET quantity = quantity - ? WHERE id = ?
");

foreach ($cartItems as $item) {
    $subtotal = $item['price'] * $item['quantity'];

    $itemStmt->bind_param("iisddi", $order_id, $item['product_id'], $item['name'], $item['price'], $item['quantity'], $subtotal);
    $itemStmt->execute();

    $updateStockStmt->bind_param("ii", $item['quantity'], $item['product_id']);
    $updateStockStmt->execute();
}

$itemStmt->close();
$updateStockStmt->close();

// ======== CLEAR CART ========
$clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
$clearCart->bind_param("i", $user_id);
$clearCart->execute();
$clearCart->close();

$conn->close();

// ✅ Step 6: Success message
echo "<script>
    alert('Order placed successfully!');
    window.location.href='../Websites/Shop.php';
</script>";
exit();
?>