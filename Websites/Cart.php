<?php 
session_start();
include '../product-page/db.php';

if (!isset($_SESSION['userid'])) {
    // If not logged in, redirect them to login page
    header("Location: ../Websites/SignIn.php?error=notloggedin");
    exit();
}

$user_id = $_SESSION["userid"];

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
    <title>Cart</title>
</head>
<body>
    <div class="main-container-cart">
        <?php include '../Websites/navbar.php'; ?>


        <h1>In Your Cart</h1>
        <div class="cart-container">
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php $subtotal = $row['price'] * $row['quantity']; $total += $subtotal; ?>

                <div class="product-info-cart" data-cart-id="<?= $row['cart_id'] ?>">
                    <img src="../product-page/uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                    <div>
                        <h1><?= htmlspecialchars($row['name']) ?></h1>
                        <p>Price: ₱<span class="price-value"><?= number_format($row['price'], 2, '.', '') ?></span></p>

                        <!-- Subtotal per item -->
                        <p class="item-subtotal">Subtotal: ₱<?= number_format($subtotal, 2) ?></p>

                        <a href="#" class="remove-btn" onclick="removeProduct(<?= $row['cart_id'] ?>, this)">Remove</a>

                        <div class="quantity-button-cart">
                            <button onclick="changeQuantity(this, 'minus', <?= $row['cart_id'] ?>); updateTotalCart();">-</button>
                            <input type="text" value="<?= $row['quantity'] ?>" readonly>
                            <button onclick="changeQuantity(this, 'plus', <?= $row['cart_id'] ?>); updateTotalCart();">+</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <div class="total-cart">
                <p>Subtotal: ₱<?= number_format($total, 2) ?></p>
                <p>Estimated Tax: ₱0.00</p>
                <p><strong>TOTAL: ₱<?= number_format($total, 2) ?></strong></p>
            </div>
        </div>

        <div class="chkout-btn-container">
            <button type="button" onclick="window.location.href='../Websites/Checkout.php';">Checkout</button>
            <button type="button" onclick="window.location.href='../Websites/Shop.php';">Back to shop</button>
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

    
<!--Confirmation Logic -->
<script>
function changeQuantity(button, action, cartId) {
    const productDiv = button.closest('.product-info-cart');
    const input = productDiv.querySelector('input');
    const price = parseFloat(productDiv.querySelector('.price-value').textContent);
    const itemSubtotal = productDiv.querySelector('.item-subtotal');
    let quantity = parseInt(input.value);

    if (action === 'minus') {
        if (quantity > 1) {
            quantity--;
        } else {
            if (confirm('Quantity is 1. Do you want to remove this product?')) {
                return removeProduct(cartId, button);
            } else {
                return;
            }
        }
    } else if (action === 'plus') {
        quantity++;
    }

    input.value = quantity;

    // update quantity in DB
    fetch('../product-page/update_quantity.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `cart_id=${cartId}&quantity=${quantity}`
    })
    .then(res => res.text())
    .then(response => {
        if (response.trim() === 'success') {
            // Update item subtotal
            const newSubtotal = price * quantity;
            itemSubtotal.textContent = `Subtotal: ₱${newSubtotal.toLocaleString(undefined, {minimumFractionDigits: 2})}`;

            // Update total cart
            updateTotalCart();
        }
    });
}

function removeProduct(cartId, element) {
    const productDiv = element.closest('.product-info-cart');
    if (confirm('Do you want to remove this product?')) {
        fetch('../product-page/remove_from_cart.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `cart_id=${cartId}`
        })
        .then(res => res.text())
        .then(() => {
            productDiv.remove();
            updateTotalCart();
        });
    }
}

/* update totals */
function updateTotalCart() {
    let total = 0;

    document.querySelectorAll('.product-info-cart').forEach(div => {
        const price = parseFloat(div.querySelector('.price-value').textContent);
        const quantity = parseInt(div.querySelector('input').value);
        const subtotal = price * quantity;
        total += subtotal;

        // update this product’s subtotal
        const itemSubtotal = div.querySelector('.item-subtotal');
        if (itemSubtotal) {
            itemSubtotal.innerHTML = `Subtotal: ₱${subtotal.toLocaleString(undefined, { minimumFractionDigits: 2 })}`;
        }
    });

    //update cart totals
    document.querySelector('.total-cart p:nth-child(1)').innerHTML =
        `Subtotal: ₱${total.toLocaleString(undefined, { minimumFractionDigits: 2 })}`;

    document.querySelector('.total-cart p:nth-child(3)').innerHTML =
        `<strong>TOTAL: ₱${total.toLocaleString(undefined, { minimumFractionDigits: 2 })}</strong>`;
}

</script>
</body>
</html>