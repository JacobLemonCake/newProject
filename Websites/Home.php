<?php 
    session_start();

    if (!isset($_SESSION['userid'])) {

        if (isset($_COOKIE["remember_token"])) {
            // auto login using token
            $token = $_COOKIE["remember_token"];

            require_once "../classes/dbh.classes.php";
            $db = new Dbh();
            $conn = $db->connect();

            $stmt = $conn->prepare("SELECT users_id, users_fname, users_lname, users_email, profile_image 
                                    FROM users WHERE remember_token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Auto login!
                $_SESSION["userid"] = $user["users_id"];
                $_SESSION["userfname"] = $user["users_fname"];
                $_SESSION["userlname"] = $user["users_lname"];
                $_SESSION["useremail"] = $user["users_email"];
                $_SESSION["profileimage"] = $user["profile_image"];
            }
        }
    }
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
    <title>Home</title>
    <style>
    @media (min-width:300px) and (max-width:1023px)  {
        body { 
        padding: 0;
        margin: 0;
        margin-top: 10vh;
        background-color: #E9DFD8;
        }
    }
    .header-container-scroll {
        background-color: rgba(233, 223, 216, 0.5); /* 0.5 = 50% opacity */
    }
    </style>
</head>
<body>
    <div class="main-container-home">
        <div class="body-home">
            <?php include '../Websites/navbar.php'; ?>


            <div class="home-header">  <!--  Home image and location link image -->
                <div>
                    <img src="../Images/home-featured-final.png" alt="Home Header">
                    <a href="https://maps.app.goo.gl/KH29Q5t3o3thm8S58"><img src="../Images/Location.png" alt="Location"></a>
                </div>
            </div>

            <div class="parol-containers first-design"> <!-- first parol -->
                <p class="popup">Christmas Special</p>
                <h1 class="popup">Parol Parol</h1>
                <p class="popup">Parol Design</p>
                <p class="popup">₱2000</p>

                <img class="popup" src="../Images/home-parol-11.png" alt="Parol">
                <img class="popup" src="../Images/christmastree-left.png" alt="christmastree-left">
                <img class="popup" src="../Images/christmastree-right.png" alt="christmastree-right">
                <a class="popup" href="../Websites/Shop.php"><button>Buy</button></a>
                <a class="popup" href="#">Go to product page  ></a>
            </div>

            <div class="parol-containers second-design"> <!-- second parol -->
                <p class="popup">Capiz <span>Special</span></p>
                <h1 class="popup">Sampaguita</h1>
                <p class="popup">Parol Design</p>
                <p class="popup">₱2000</p>

                <img class="popup" src="../Images/home-parol-22.png" alt="Parol">
                <img class="popup" src="../Images/sparkling-left.png" alt="sparkling-left">
                <img class="popup" src="../Images/sparkling-right.png" alt="sparkling-right">
                <a class="popup" href="../Websites/Shop.php"><button>Buy</button></a>
                <a class="popup" href="#">Go to product page  ></a>
            </div>

            <div class="parol-containers third-design"> <!-- third parol  -->
                <p class="popup">Capiz Special</p>
                <h1 class="popup">Parol Parol</h1>
                <p class="popup">Parol Design</p>
                <p class="popup">₱2000</p>

                <img class="popup" src="../Images/home-parol-3.png" alt="Parol">
                <a class="popup" href="../Websites/Shop.php"><button>Buy</button></a>
                <a class="popup" href="#">Go to product page  ></a>
            </div>
            
            <div class="home-redirect-container"> <!-- blur image or home to about us -->
                <img src="../Images/blur-bg-home.png" alt="blur-image">
                <div>
                    <p>Pampanag Originals</p>
                    <h1>Assembled in San Fernando</h1>
                    <a href="#"><button>About Us</button></a>
                </div>
            </div>

            <!-- pc version >>>>>>>>>>>> -->
          
            <div class="first-scroll parol-scrolling-container">
                <img src="../Images/home-picture-one.png" alt="home-picture">
                <button class="button1" onclick="window.location.href='../Websites/Shop.php';">Buy Now</button>
            </div>

            <div class="container-black"> <!-- for the bg to not fade -->
                <div class="second-scroll parol-scrolling-container">
                    <img src="../Images/home-picture-two.png" alt="home-picture">
                    <a href="../Websites/Shop.php"><button class="button2">Buy Now</button></a>
                </div>
            </div>
          
            <div class="third-scroll parol-scrolling-container">
                <img src="../Images/home-picture-three-enhance.png" alt="home-picture">
                <a href="../Websites/Shop.php"><button class="button3">Buy Now</button></a>
            </div>
        
            <div class="last-home-container">
                <img src="../Images/home-pc-last-pic.png" alt="bg-parols-pictures">
                <div>
                    <p>Pampanga Originals</p>
                    <h1>Assembled in San <br>Fernando</h1>
                    <a href="../Websites/Shop.php"><button>Buy Now</button></a>
                </div>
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
</body>
</html>