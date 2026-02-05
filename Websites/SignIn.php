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
    <link rel="stylesheet" media="screen and (min-width:300px)" href="Mobile.css?v=1.0.1">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="Laptop.css">
    <script src="../Websites/login.js"></script>
    <title>Sign In</title>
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
                <form action="../includes/login.inc.php" method="post">
                    <div class="form-container">
                        <h1>Sign In</h1>
                        <input type="text" name="email" placeholder="Email">
                        <div>
                            <input id="password" type="password" name="password" placeholder="Password">
                            <button class="eye-icon eye-close" type="button"></button>
                        </div>
                        <label class="checkbox-label">
                            <input type="checkbox" class="checkbox-1" checked="checked" name="remember">
                            <span>Remember me</span>
                        </label>
                        <button type="submit" name="submit">Sign In</button>
                        <a href="#">Forgot your password?</a>
                        <p>Don't Have an account? <a href="../Websites/SignUp.php">Sign up</a></p>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-bottom-left bg-image"></div>
        <div class="bg-bottom-right bg-image"></div>
        <div class="bg-top-left bg-image"></div>
    </div>




    <?php if (isset($_GET["verify"]) && $_GET["verify"] == 0): ?>
        <div id="verifyModal" class="verify-modal">
            <div class="verify-modal-content">
                <h2>Email Not Verified</h2>
                <p>Please verify your email first before logging in.</p>
                <button onclick="closeVerifyModal()">Okay</button>
            </div>
        </div>

        <style>
        .verify-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .verify-modal-content {
            background: #fff;
            padding: 30px;
            max-width: 350px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .verify-modal-content h2 {
            margin-bottom: 10px;
            font-size: 24px;
            color: #cc0000;
        }
        .verify-modal-content button {
            margin-top: 15px;
            padding: 10px 20px;
            border: none;
            background: #cc0000;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }
        .verify-modal-content button:hover {
            opacity: 0.9;
        }
        </style>

        <script>
        function closeVerifyModal() {
            document.getElementById("verifyModal").style.display = "none";
        }
        </script>

    <?php endif; ?>
</body>
</html>