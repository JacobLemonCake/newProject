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
    <link rel="stylesheet" media="screen and (min-width:300px)" href="Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="Laptop.css">
    <script src="../Websites/login.js"></script>
    <title>Sign Up</title>
    <style>
        body {background-image: linear-gradient(#F87C4F, #CCCC00);}
        .header-container {border: none;box-shadow: none;}
        @media (min-width:1024px) {
            .header-container {background-color: transparent;}
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="side">
            <div class="bg-center bg-image"></div>
        </div>
        <div class="body-container">
            <?php include '../Websites/navbar.php'; ?>

            <div class="log-in-container">
                <form action="../includes/signup.inc.php" method="post">
                    <div class="form-container">
                        <h1>Sign Up</h1>
                        <input type="text" name="fname" placeholder="First name">
                        <input type="text" name="lname" placeholder="Last name">
                        <input type="text" name="email" placeholder="Email">
                        <div>
                            <input id="password" type="password" name="password" placeholder="Password">
                            <button class="eye-icon eye-close" type="button"></button>
                        </div>
                        <label class="checkbox-label">
                            <input type="checkbox" class="checkbox-1" checked="checked" name="remember">
                            <span>Remember me</span>
                        </label>
                        <button type="submit" name="submit">Sign Up</button>
                        <p>Already have an account? <a href="../Websites/SignIn.php">Sign in</a></p>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-bottom-left bg-image"></div>
        <div class="bg-bottom-right bg-image"></div>
        <div class="bg-top-left bg-image"></div>
    </div>
</body>
</html>