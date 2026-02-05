<?php
//1111
//222
//333
//444
session_start();
include '../product-page/db.php';

$user_id = $_SESSION["userid"];

// FETCH USER INFO
$userQuery = $conn->prepare("
    SELECT users_fname, users_lname, users_email, 
           address_line1, phone
    FROM ooplogin.users 
    WHERE users_id = ?
");
$userQuery->bind_param("i", $user_id);
$userQuery->execute();
$userData = $userQuery->get_result()->fetch_assoc();

// ====== FETCH CART ITEMS ======
$sql = "SELECT c.id AS cart_id, p.name, p.price, p.image, c.quantity 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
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
    <title>Checkout</title>
    <style> 
        body {background-color: #F5F5F5;}
    </style>
</head>
<body>
    <div class="main-container-checkout">
        <?php include '../Websites/navbar.php'; ?>

        <img src="../Images/Logo.png" alt="Logo">
        <!-- cart -->
        
        <div class="checkout-container">
            <div class="checkout-h">
                <h1>In Your Cart</h1>
            </div>

            <?php while ($row = $result->fetch_assoc()): ?>
                <?php 
                    $subtotal = $row['price'] * $row['quantity']; 
                    $total += $subtotal; 
                ?>
                <div class="product-info-cart">
                    <img src="../product-page/uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                    <div>
                        <h1><?= htmlspecialchars($row['name']) ?></h1>
                        <p>Qty: <?= $row['quantity'] ?> × ₱<?= number_format($row['price'], 2) ?></p>
                        <p>Subtotal: ₱<?= number_format($subtotal, 2) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>

            <div class="total-cart">
                <p>Subtotal: ₱<?= number_format($total, 2) ?></p>
                <p>Estimated Tax: ₱0.00</p>
                <p>Shipping fee: <span id="shippingFee">₱0.00</span></p>
                <p><strong>TOTAL: <span id="totalDisplay">₱<?= number_format($total, 2) ?></span></strong></p>
            </div>
        </div>

        <form class="checkout-form" action="../product-page/checkout_process.php" method="POST">
        <!-- information form -->
            <div class="checkout-container-info">
                <div class="checkout-h">
                    <h1>1. Information</h1>
                </div>
                <div class="checkout-allinfo-container">
                    <div class="checkout-allinfo">
                        <div>
                            <input type="text" name="firstname" placeholder="First name" 
                                value="<?= htmlspecialchars($userData['users_fname'] ?? '') ?>" required>
                            <input type="text" name="lastname" placeholder="Last name" 
                                value="<?= htmlspecialchars($userData['users_lname'] ?? '') ?>" required>
                        </div>
                        <input type="text" name="address" placeholder="Home/Office Address" 
                            value="<?= htmlspecialchars($userData['address_line1'] ?? '') ?>" required>
                        <h1>Contact Information</h1>
                        <div class="email-phone-container">
                            <input type="text" name="email" placeholder="Email" 
                                value="<?= htmlspecialchars($userData['users_email'] ?? '') ?>" required>
                            <input type="text" name="phone" placeholder="Phone number"
                                value="<?= htmlspecialchars($userData['phone'] ?? '') ?>" required>
                        </div>
                        <textarea class="info-notes" name="notes" placeholder="Note / Details"></textarea>
                    </div>
                </div>
            </div>


            <!-- Payment method -->
            <div class="checkout-container-info">
                <div class="checkout-h">
                    <h1 class="payment-header">2. Payment Method</h1>
                </div>
                <div class="checkout-allinfo-container">
                    <div class="checkout-allinfo payment-allinfo">
                        <div class="gcash-cash-container">
                            <label>
                                <input type="radio" name="payment" value="Pick Up" required>
                                <img src="../Images/Pick-Up.png" class="gcash-image" alt="Pick-Up">
                            </label>
                            <label>
                                <input type="radio" name="payment" value="Cash" required>
                                <img src="../Images/Cash.png" alt="Cash">
                            </label>
                        </div>
                    </div>
                </div>
            </div>

           <!--  Submit/Cancel -->
            <div class="chkout-btn-container">
                <button type="submit">Checkout</button>
                <button type="button" onclick="window.location.href='../Websites/Cart.php';">Cancel</button>
            </div>

            <input type="hidden" name="final_total" id="finalTotalInput" value="<?= $total ?>">
            <input type="hidden" name="shipping_fee" id="shippingFeeInput" value="0">
        </form>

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



<script>
document.addEventListener("DOMContentLoaded", () => {
    let baseTotal = <?= $total ?>;
    let shippingDisplay = document.getElementById("shippingFee");
    let totalDisplay = document.getElementById("totalDisplay");
    let finalTotalInput = document.getElementById("finalTotalInput");
    let shippingFeeInput = document.getElementById("shippingFeeInput");

    document.querySelectorAll("input[name='payment']").forEach(option => {
        option.addEventListener("change", function() {
            let shipping = 0;
            let finalTotal = baseTotal;

            if (this.value === "Cash") {
                shipping = 50;
                finalTotal += 50;
            }

            shippingDisplay.textContent = "₱" + shipping.toFixed(2);
            totalDisplay.textContent = "₱" + finalTotal.toFixed(2);

            // Send to backend
            finalTotalInput.value = finalTotal;
            shippingFeeInput.value = shipping;
        });
    });
});
</script>

</body>
</html>