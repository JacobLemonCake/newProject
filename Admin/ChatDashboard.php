<?php
// session_start();
include '../product-page/db.php';

// OPTIONAL: If you want this page restricted to admin only:
// if (!isset($_SESSION["isAdmin"]) || $_SESSION["isAdmin"] !== true) {
//     header("location: ../Websites/SignIn.php");
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Chat Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .chat-list { height: 90vh; overflow-y: auto; }
        .chat-box { height: 80vh; border: 1px solid #ccc; padding: 10px; overflow-y: auto; }
        .message-admin { text-align: right; color: blue; }
        .message-user { text-align: left; }
    </style>
</head>
<body>

<div class="container-fluid mt-3">
    <div class="row">

        <!-- LEFT: USER LIST -->
        <div class="col-3">
            <h4>Users</h4>
            <div id="user-list" class="list-group chat-list"></div>
        </div>

        <!-- RIGHT: CHAT WINDOW -->
        <div class="col-9">
            <h4 id="chat-title">Select a user</h4>

            <div id="chat-box" class="chat-box"></div>

            <form id="admin-chat-form" class="mt-2" style="display:none;">
                <div class="input-group">
                    <input type="text" id="admin-input" class="form-control" placeholder="Type a reply...">
                    <button class="btn btn-primary">Send</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="../Admin/AdminChat.js"></script>

</body>
</html>