<?php
include '../product-page/db.php';

//1111
// Get users AND count unread messages
$sql = "
    SELECT 
        u.users_id, 
        u.users_fname, 
        u.users_lname,
        u.profile_image,
        (
            SELECT COUNT(*) FROM chat_messages 
            WHERE user_id = u.users_id AND is_read = 0 AND message IS NOT NULL
        ) AS unread
    FROM ooplogin.users u
    ORDER BY unread DESC, u.users_fname ASC
";

$result = $conn->query($sql);
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);
?>