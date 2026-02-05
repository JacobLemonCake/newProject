<!-- 111111 -->
 <!-- 2345 -->
<?php
// session_start();
// include '../product-page/db.php';

// if (!isset($_POST["user_id"], $_POST["reply"])) {
//     die("Missing parameters");
// }

// $user_id = $_POST["user_id"];
// $reply = $_POST["reply"];

// // Prepare the statement
// $sql = $conn->prepare("
//     INSERT INTO chat_messages (user_id, admin_reply, timestamp)
//     VALUES (?, ?, NOW())
// ");

// // Bind parameters (user_id = int, admin_reply = string)
// $sql->bind_param("is", $user_id, $reply);

// // Execute
// if ($sql->execute()) {
//     echo "success";
// } else {
//     echo "error: " . $sql->error;
// }

// 111111 
// 2222
// 33
// 44 last
session_start();
include '../product-page/db.php';

$user_id = $_POST["user_id"];
$reply = $_POST["reply"];

$sql = $conn->prepare("
    INSERT INTO chat_messages (user_id, admin_reply, is_read, timestamp)
    VALUES (?, ?, 1, NOW())
");
$sql->bind_param("is", $user_id, $reply);
$sql->execute();

// After admin replies, mark all user messages as read
$update = $conn->prepare("
    UPDATE chat_messages 
    SET is_read = 1
    WHERE user_id = ? AND message IS NOT NULL
");
$update->bind_param("i", $user_id);
$update->execute();

echo "success";
?>