<?php
session_start();
// ======== DATABASE CONNECTION ========
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ooplogin";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ======== ADD ADMIN ========
// 1st ver
$message = ""; // for user feedback

if (isset($_POST['add_admin'])) {
    $fname = trim($_POST['admin_fname']);
    $lname = trim($_POST['admin_lname']);
    $email = trim($_POST['admin_email']);
    $password = trim($_POST['admin_password']);

    if (!empty($fname) && !empty($lname) && !empty($email) && !empty($password)) {

        // Check if email already exists in users table
        $check = $conn->prepare("SELECT * FROM users WHERE users_email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "<div class='alert alert-danger alert-dismissible fade show'>⚠️ Email already exists in users list!</div>";
        } else {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert into users table
            $stmt1 = $conn->prepare("INSERT INTO users (users_fname, users_lname, users_email, users_password) VALUES (?, ?, ?, ?)");
            $stmt1->bind_param("ssss", $fname, $lname, $email, $hashedPassword);
            $stmt1->execute();
            $stmt1->close();

            // Insert into admins table
            $isMain = isset($_POST['is_main_admin']) ? 1 : 0; // Checkbox value

            $stmt2 = $conn->prepare("INSERT INTO admins (admin_name, admin_email, is_main_admin) VALUES (?, ?, ?)");
            $fullName = $fname . ' ' . $lname;
            $stmt2->bind_param("ssi", $fullName, $email, $isMain);
            $stmt2->execute();
            $stmt2->close();

            $message = "<div class='alert alert-success alert-dismissible fade show'>✅ Admin and user account added successfully!</div>";
        }

        $check->close();
    } else {
        $message = "<div class='alert alert-warning alert-dismissible fade show'>⚠️ Please fill out all fields!</div>";
    }
}

// ======== REMOVE ADMIN ========
if (isset($_GET['remove'])) {
    $emailToRemove = $_GET['remove'];
    $stmt = $conn->prepare("DELETE FROM admins WHERE admin_email = ?");
    $stmt->bind_param("s", $emailToRemove);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ======== FETCH ADMINS ========
$adminList = $conn->query("SELECT admin_name, admin_email, is_main_admin FROM admins");

// checking if main admin or no
$isMainAdmin = false; // default

if (isset($_SESSION['useremail'])) {
    $email = $_SESSION['useremail'];

    $checkMain = $conn->prepare("SELECT is_main_admin FROM admins WHERE admin_email = ? LIMIT 1");
    $checkMain->bind_param("s", $email);
    $checkMain->execute();
    $checkMainResult = $checkMain->get_result();

    if ($row = $checkMainResult->fetch_assoc()) {
        $isMainAdmin = (bool)$row['is_main_admin'];
    }

    $checkMain->close();
}
?>

<!-- for alert animation -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const alertBox = document.querySelector(".alert");
    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.add("fade");
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500); // Remove after fade
        }, 3000); // 3 seconds delay before fade starts
    }
});
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" media="screen and (min-width:300px)" href="Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="Laptop.css">
    <title>Admin Page</title>
    <style>
        .header-container {
            position: fixed;
            z-index: 10;
        }
        body {
            background-color: #F5F5F5;
        }
    </style>
</head>
<body>
    <div class="main-container-admin">
        <?php include '../Websites/navbar.php'; ?>

        <div class="admin-container">
            <?php include '../Websites/sideNavbarAdmin.php'; ?>

            <div class="admin-body-container">
                <div class="admin-body">

                    <h1>Admins List</h1>
                    <?php if (isset($_POST['add_admin']) && !empty($message)): ?>
                        <?= $message ?>
                    <?php endif; ?>
                    <table class="admin-table">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <?php if ($isMainAdmin) { ?>
                            <th>Actions</th>
                            <?php }; ?>
                        </tr>
                        <?php if ($adminList->num_rows > 0): ?>
                            <?php while ($row = $adminList->fetch_assoc()): ?>
                                <tr class="<?= $row['is_main_admin'] ? 'main-admin' : '' ?>">
                                    <td><?= htmlspecialchars($row['admin_name']) ?></td>
                                    <td class="email-table-column"><?= htmlspecialchars($row['admin_email']) ?></td>
                                    <td><?= $row['is_main_admin'] ? 'Main Admin' : 'Admin' ?></td>
                                    <?php if ($isMainAdmin && $row['admin_email'] !== $_SESSION['useremail']) { ?>
                                        <td>
                                            <a class="remove-btn" href="?remove=<?= urlencode($row['admin_email']) ?>"
                                            onclick="return confirm('Are you sure you want to remove this admin?');">Remove</a>
                                        </td>
                                    <?php } elseif ($isMainAdmin) { ?>
                                        <td><em>(You)</em></td>
                                    <?php } ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align:center;">No admins found</td></tr>
                        <?php endif; ?>
                    </table>

                    <!-- 1st ver -->
                    <?php if ($isMainAdmin) { ?>
                    <form class="add-form-admin" method="POST" action="">
                        <input type="text" name="admin_fname" placeholder="First Name" required>
                        <input type="text" name="admin_lname" placeholder="Last Name" required>
                        <input type="email" name="admin_email" placeholder="Email" required>
                        <input type="password" name="admin_password" placeholder="Password" required>

                        <!-- <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="is_main_admin" value="1">
                            Set as Main Admin
                        </label> -->

                        <button type="submit" name="add_admin">Add Admin</button>
                    </form>
                    <?php }; ?>
                </div>
            </div>
        </div>
    </div>
    

</body>
</html>