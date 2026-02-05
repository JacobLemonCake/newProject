<?php
require_once __DIR__ . '/dbh.classes.php';
require_once __DIR__ . '/dbh.classes.php';
require_once __DIR__ . '/../phpmailer/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/SMTP.php';
require_once __DIR__ . '/../phpmailer/Exception.php';

if (!isset($_GET['email']) || !isset($_GET['token'])) {
    die("Invalid link");
}

$email = $_GET['email'];
$token = $_GET['token'];

$db = new Dbh();
$conn = $db->connect(); // PDO connection

$stmt = $conn->prepare("SELECT * FROM users WHERE users_email = ? AND verification_token = ? LIMIT 1");
$stmt->execute([$email, $token]); // PDO uses execute with array
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Invalid or expired token");
}

// Update user as verified
$update = $conn->prepare("UPDATE users SET email_verified = 1, verification_token = NULL WHERE users_email = ?");
$update->execute([$email]);

echo "<h2>Email verified successfully!</h2>";
echo "<p>You can now <a href='.../Websites/SignIn.php'>Sign In</a></p>";