<?php
session_start();

require_once "../classes/dbh.classes.php";
$db = new Dbh();
$conn = $db->connect();

// If user is logged in and has a token in DB → delete it
if (isset($_SESSION['userid'])) {
    $stmt = $conn->prepare("UPDATE users SET remember_token = NULL WHERE users_id = ?");
    $stmt->execute([$_SESSION['userid']]);
}

// Destroy session
session_unset();
session_destroy();

// Remove remember cookie
if (isset($_COOKIE["remember_token"])) {
    setcookie("remember_token", "", time() - 3600, "/", "", false, true);
}

// Redirect
header("Location: ../Websites/SignIn.php?error=none");
exit();
