<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/../phpmailer/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/SMTP.php';
require_once __DIR__ . '/../phpmailer/Exception.php';



//1111
class Signup extends Dbh {

    protected function setUser($fname, $lname, $email, $password) {
        $token = bin2hex(random_bytes(32)); // create token

        $stmt = $this->connect()->prepare('INSERT INTO users (users_fname, users_lname, users_email, users_password, verification_token) VALUES (?,?,?,?,?);');

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        if(!$stmt->execute(array($fname, $lname, $email, $hashedPassword, $token))) {
            $stmt = null;
            header("location: ../Websites/SignUp.php?error=stmtfailed");
            exit();
        }

        $stmt = null;

        // send verification email after saving token
        $this->sendVerificationEmail($email, $token);
    }

    protected function checkUser($email) {
        $stmt = $this->connect()->prepare('SELECT users_email FROM users WHERE users_email = ?;');

        if(!$stmt->execute(array($email))) {
            $stmt = null;
            header("location: ../Websites/SignUp.php?error=stmtfailed");
            exit();
        }

        $resultCheck = false;
        if($stmt->rowCount() > 0) {
            $resultCheck = false;
        } else {
            $resultCheck = true;
        }

        return $resultCheck;
    }


    private function sendVerificationEmail($email, $token) {
        $mail = new PHPMailer();

        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "reaperk1ng1321@gmail.com"; 
        $mail->Password = "jafi rujk osgk qncb"; 
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->isHTML(true);
        $mail->setFrom("YOUR_GMAIL@gmail.com", "Your Website Name");
        $mail->addAddress($email);

        $mail->Subject = "Verify Your Email";
        $verifyLink = "http://localhost/Project1/classes/verify.php?email=$email&token=$token";

        $mail->Body = "<h2>Email Verification</h2>
                    <p>Click the link below to verify your email:</p>
                    <a href='$verifyLink'>Verify Email</a>";

        if (!$mail->send()) {
            echo "Email sending failed: " . $mail->ErrorInfo;
            exit();
        }
    }
}