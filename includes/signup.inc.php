<?php 

if(isset($_POST["submit"]))
{
    // grabbing data
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // instatiate SignupContr class
    include "../classes/dbh.classes.php";
    include "../classes/signup.classes.php";
    include "../classes/signup-contr.classes.php";
    $signup = new SignupContr($fname, $lname, $email, $password);

    // Running error handlers and user signup
    $signup->signupUser();

    // Going back to front page
    header("location: ../Websites/SignIn.php?error=none");
}