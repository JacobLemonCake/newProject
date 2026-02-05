<?php 
//11111
//2222
class Login extends Dbh {

    protected function getUser($email, $password) {
        $email = strtolower(trim($email));

        $stmt = $this->connect()->prepare(
            'SELECT users_id, users_fname, users_lname, users_email, users_password, profile_image, email_verified 
            FROM users WHERE users_email = ?;'
        );

        if(!$stmt->execute([$email])) {
            header("location: ../Websites/SignIn.php?error=stmtfailed");
            exit();
        }

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            header("location: ../Websites/SignIn.php?error=usernotfound");
            exit();
        }

        if ($user["email_verified"] == 0) {
            // header("location: ../Websites/SignIn.php?error=verifyemail");
            header("location: ../Websites/SignIn.php?verify=0");
            exit();
        }

        if (!password_verify($password, $user["users_password"])) {
            header("location: ../Websites/SignIn.php?error=wrongpassword");
            exit();
        }

        

        session_start();
        $_SESSION["userid"] = $user["users_id"];
        $_SESSION["userfname"] = $user["users_fname"];
        $_SESSION["userlname"] = $user["users_lname"];
        $_SESSION["useremail"] = $user["users_email"];
        $_SESSION["profileimage"] = $user["profile_image"];



        // Remember Me system
        if (isset($_POST["remember"])) {
            // Generate secure token
            $token = bin2hex(random_bytes(32));

            // Save token to database
            $stmt = $this->connect()->prepare("UPDATE users SET remember_token = ? WHERE users_id = ?");
            $stmt->execute([$token, $user["users_id"]]);

            // Set cookie for 30 days
            setcookie(
                "remember_token",
                $token,
                time() + (86400 * 30),
                "/",
                "",
                false,
                true // HttpOnly
            );
        }

        return $user;
    }
}