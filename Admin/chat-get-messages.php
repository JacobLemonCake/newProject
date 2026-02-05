<?php
/* 1 */
include '../product-page/db.php';

$user_id = $_GET["user_id"];

// Fetch messages
$sql = $conn->prepare("
    SELECT * FROM chat_messages 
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

// Mark user's messages as read
$update = $conn->prepare("
    UPDATE chat_messages 
    SET is_read = 1 
    WHERE user_id = ? 
      AND message IS NOT NULL 
      AND is_read = 0
");
$update->bind_param("i", $user_id);
$update->execute();

echo json_encode($messages);
?>