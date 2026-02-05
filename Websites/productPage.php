<!-- test test test -->
<?php 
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
    <script src="animation.js"></script>
    <link rel="stylesheet" media="screen and (min-width:300px)" href="Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="Laptop.css">
    <title>Product</title>
</head>
<body>
    <div class="productP-container">
        <?php include '../Websites/navbar.php'; ?>
        <img class="pPage-bg-1" src="../Images/AboutParol.png" alt="">
        <img class="pPage-bg-2" src="../Images/AboutParol.png" alt="">
        <img class="pPage-bg-3" src="../Images/parol-design2.png" alt="">
        <img class="pPage-bg-4" src="../Images/AboutParol.png" alt="">

        <div class="the-product-container">
            <div class="product-contents">
                <img src="../Parols/20 Poinsettia Col3.jfif" alt="">
                <div class="title-contents">
                    <h1>Parol pinsettia</h1>
                    <h3>₱2000</h3>
                    <hr>
                    <h2>Size:</h2>
                    <div class="product-sizes">
                        <button>6"</button>
                        <button>8"</button>
                        <button>10"</button>
                    </div>
                    <h2>Quantity:</h2>
                    <div class="product-quantity">
                        <button>-</button>
                        <input>
                        <button>+</button>
                        <p>5 stocks available</p>
                    </div>
                    <div class="products-add-to-order">
                        <button>Add to orders</button>
                    </div>  
                </div>

            </div>
        </div>
    </div>
</body>
</html>