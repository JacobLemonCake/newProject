<?php
session_start();
include '../product-page/db.php'; // ✔ your connection file

if (!isset($_SESSION["userid"])) {
    exit;
}

$message = $_POST["message"];
$user_id = $_SESSION["userid"];

$stmt = $conn->prepare("INSERT INTO chat_messages (user_id, message) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $message);
$stmt->execute();
$stmt->close();
?>