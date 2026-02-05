<?php 

// if(isset($_POST["submit"]))
// {
//     // grabbing data
//     $email = $_POST["email"];
//     $password = $_POST["password"];

//     // instatiate SignupContr class
//     include "../classes/dbh.classes.php";
//     include "../classes/login.classes.php";
//     include "../classes/login.contr.classes.php";
//     $login = new LoginContr($email, $password);

//     // Running error handlers and user signup
//     $login->loginUser();

//     // Going back to front page
//     header("location: ../Websites/Home.php?error=none");
// }

if (isset($_POST["submit"])) {
    // Grab input safely
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    // Sanitize email
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // Load classes
    include "../classes/dbh.classes.php";
    include "../classes/login.classes.php";
    include "../classes/login.contr.classes.php";

    // Instantiate Login controller
    $login = new LoginContr($email, $password);

    // Run login
    $login->loginUser();
    
        // detecting if admin or no
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "ooplogin";
        $conn = new mysqli($servername, $username, $password, $dbname);
        $isAdmin = false;
        if (isset($_SESSION["useremail"])) {
        $email = $_SESSION["useremail"];

        $stmt = $conn->prepare("SELECT 1 FROM admins WHERE admin_email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $isAdmin = true;
            header("location: ../product-page/dashboard.php");
            exit();
        }

        $stmt->close();
        }

    // If loginUser() succeeds, go to homepage
    header("location: ../Websites/Home.php");
    exit();
} else {
    header("location: ../Websites/SignIn.php?error=invalidaccess");
    exit();
}