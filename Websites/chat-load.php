<?php
session_start();
include '../product-page/db.php';

if (!isset($_SESSION["userid"])) {
    exit;
}

$user_id = $_SESSION["userid"];

$sql = $conn->prepare("
    SELECT message, admin_reply, timestamp 
    FROM chat_messages 
    WHERE user_id = ?
    ORDER BY timestamp ASC
");
$sql->bind_param("i", $user_id);
$sql->execute();
$result = $sql->get_result();

$messages = [];

while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode($messages);
?>