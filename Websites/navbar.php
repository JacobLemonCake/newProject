<!-- first -->
<?php
$current_page = basename($_SERVER['PHP_SELF']);


// for getting data in admin
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ooplogin";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// checking if user is admin or not
$isAdmin = false;

if (isset($_SESSION["useremail"])) {
    $email = $_SESSION["useremail"];

    $stmt = $conn->prepare("SELECT 1 FROM admins WHERE admin_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $isAdmin = true;
    }

    $stmt->close();
}
?>

<?php
if (isset($_SESSION["userid"]) && (!$isAdmin)) {
    include '../Websites/chat-box.php';
}
?>
<div <?php if ($current_page == 'Home.php') { ?>
                class ="header-container-scroll"> <?php } 
            elseif ($current_page == 'AboutUs.php') { ?>
                class ="header-container-about-us transparent-theme">
            <?php } 
            else {  ?>
                class="header-container">
            <?php } ?>
    <div class="header-logo">
        <img src="../Images/Logo.png" alt="Logo">
    </div>

    <div class="header-items">
        <?php if (!$isAdmin) { ?>
        <a class = "<?php if ($current_page == 'Home.php') {?> active <?php } ?>" href="../Websites/Home.php">Home</a>
        <a class = "<?php if ($current_page == 'Shop.php') {?> active <?php } ?>" href="../Websites/Shop.php">Shop</a>
        <a class = "<?php if ($current_page == 'AboutUs.php') {?> active <?php } ?>" href="../Websites/AboutUs.php">About Us</a>
        <?php }; ?>
    </div>

    <div class="menu-container">
        <div class="header-icons">
            <?php 
            if(isset($_SESSION["userid"]) && (!$isAdmin)) // if login shows user name
            { ?>
            <a href="../Websites/UsersProfile.php"><img src="../Profile/<?= $_SESSION['profileimage'] ?>" alt="Profile"></a>
            <!-- <a class="nav-fname" href="../Websites/UsersProfile.php"><?php echo $_SESSION["userfname"]; ?></a> -->
            <!-- <a class="nav-logout" href="../includes/logout.inc.php">Logout</a> -->
            <?php 
            } 
            else 
            { ?>
                <?php if (!$isAdmin) { ?>
                    <a href="../Websites/SignIn.php"><img src="../Images/LogInIconActive.png" alt="Login Icon"></a>
                <?php }; ?>
            <?php } ?>
            
            <?php if (isset($_SESSION["userid"]) && (!$isAdmin)) { ?>
            <a href="../Websites/Cart.php"><img src="../Images/Cart.png" alt="Cart"></a>
            <?php }; ?>

            <?php if ($isAdmin) { ?>
            <a style="font-weight: bold; font-size:20px;" class="dropdown-item" href="../includes/logout.inc.php">Logout</a>
            <?php }; ?>
        </div>
    
        <div class="dropdown menu menu-icon">
            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../Images/Menu.png" alt="Menu" style="width:2rem; height:2rem">
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <?php if (!$isAdmin) { ?>
                <li><a class="dropdown-item <?php if ($current_page == 'Home.php') {?> active <?php } ?>" href="../Websites/Home.php">Home <i class="bi bi-chevron-right float-end"></i></a></li>
                <li><a class="dropdown-item <?php if ($current_page == 'Shop.php') {?> active <?php } ?>" href="../Websites/Shop.php">Shop <i class="bi bi-chevron-right float-end"></i></a></li>
                <li><a class="dropdown-item <?php if ($current_page == 'AboutUs.php') {?> active <?php } ?>" href="../Websites/AboutUs.php">About Us <i class="bi bi-chevron-right float-end"></i></a></li>
                <?php }; ?>

                <?php 
                if(isset($_SESSION["userid"])) { ?>
                <!-- <li><a class="dropdown-item" href="../includes/logout.inc.php">Logout <i class="bi bi-chevron-right float-end"></i></a></li> -->
                <?php } ?>
                
            </ul>
        </div>
    </div>

</div>