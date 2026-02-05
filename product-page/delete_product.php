<?php
include 'db.php';

$id = $_GET['id'];

// Delete image file
$result = $conn->query("SELECT image FROM products WHERE id = $id");
$row = $result->fetch_assoc();
if ($row && file_exists("uploads/" . $row['image'])) {
    unlink("uploads/" . $row['image']);
}

// Delete from DB
$conn->query("DELETE FROM products WHERE id = $id");

header("Location: index.php");
?>