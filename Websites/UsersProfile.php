<?php
session_start();
//111
/// 222
// REQUIRE USER LOGIN
if (!isset($_SESSION['userid'])) {
    header("Location: ../Websites/SignIn.php");
    exit();
}

$userID = $_SESSION['userid'];

// DATABASE CONNECT
$conn = new mysqli("localhost", "root", "", "ooplogin");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// ------------------------------
// FETCH USER DATA
// ------------------------------
$stmt = $conn->prepare("
    SELECT users_fname, users_lname, users_email, phone, fullname, 
           address_line1, address_line2, city, province, profile_image 
    FROM users 
    WHERE users_id = ?
");
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) die("User not found.");
$user = $result->fetch_assoc();

// ------------------------------
// UPDATE BASIC INFO
// ------------------------------
if (isset($_POST['update_profile'])) {

    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $fullname = $_POST['fullname'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];

    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $city = $_POST['city'];
    $province = $_POST['province'];

    $stmt = $conn->prepare("
    UPDATE users SET 
        users_email=?, fullname=?, users_fname=?, users_lname=?,
        phone=?,                   /* ← NEW */
        address_line1=?, 
        address_line2=?, 
        city=?, 
        province=?
    WHERE users_id=?
    ");

    $stmt->bind_param("sssssssssi", 
        $email, $fullname, $fname, $lname,
        $phone,                // ← NEW
        $address1, $address2, $city, $province,
        $userID
    );

    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
    } else {
        $error = "Error updating profile.";
    }
}


// ------------------------------
// PASSWORD RESET
// ------------------------------
if (isset($_POST['update_password'])) {

    if ($_POST['password'] !== $_POST['re_password']) {
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET users_password=? WHERE users_id=?");
        $stmt->bind_param("si", $hashed, $userID);
        $stmt->execute();

        $success = "Password updated successfully!";
    }
}


// ------------------------------
// PROFILE IMAGE UPLOAD
// ------------------------------
if (isset($_POST['update_image'])) {

    if (!empty($_FILES['profile_image']['name'])) {

        $fileName = time() . "_" . basename($_FILES['profile_image']['name']);
        $targetPath = "../Profile/" . $fileName;

        move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath);

        $stmt = $conn->prepare("UPDATE users SET profile_image=? WHERE users_id=?");
        $stmt->bind_param("si", $fileName, $userID);
        $stmt->execute();

        $success = "Profile picture updated!";
    }
}
$_SESSION["profileimage"] = $user["profile_image"];
?>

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
    <title>Shop</title>
    <style>
        .footer {
            margin-top: 5em;
        }
        .header-container {
            position: fixed;
        }
    </style>
</head>
<body>
    <?php include '../Websites/navbar.php'; ?>
    <div class="users-main-container" style="display: flex; justify-content:center;">
        <div class="users-body">
            <button class="menu-popup"></button>
            
            <div class="dropdown menu">
            <button class="btn dropdown-toggle menu-popup" type="button" data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item <?php if ($current_page == 'UsersProfile.php') {?> active <?php } ?>" href="../Websites/UsersProfile.php">Profile <i class="bi bi-chevron-right float-end"></i></a></li>
                <li><a class="dropdown-item" href="../Websites/UsersOrders.php">Orders <i class="bi bi-chevron-right float-end"></i></a></li>
                <li><a class="dropdown-item" href="../includes/logout.inc.php">Logout <i class="bi bi-chevron-right float-end"></i></a></li>
            </ul>
            </div>



            <div class="users-menu">
                <a href="../Websites/UsersProfile.php">Profile</a>
                <a href="../Websites/UsersOrders.php">Order History</a>
                <a class="nav-logout" href="../includes/logout.inc.php">Logout</a>
            </div>

            <form class="users-info" style="position: relative;" method="POST" enctype="multipart/form-data">

                <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
                <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

                <h2 style="margin: 0;">Username's Profile</h2>
                <hr>

                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['users_email']) ?>" readonly>

                <label>Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">

                <label>First Name</label>
                <input type="text" name="fname" value="<?= htmlspecialchars($user['users_fname']) ?>">

                <label>Last Name</label>
                <input type="text" name="lname" value="<?= htmlspecialchars($user['users_lname']) ?>">

                <label>Full Name</label>
                <input type="text" name="fullname" value="<?= htmlspecialchars($user['users_fname'] . ' ' .  $user['users_lname']) ?>" readonly>

                <button name="update_profile" class="change-name">Update Profile</button>

                <div class="user-pic-con">

                    <img class="user-pic" src="../Profile/<?= $user['profile_image'] ?>" alt="">

                    <!-- Hidden file input -->
                    <input type="file" name="profile_image" id="profileInput" style="display:none;" accept="image/*">

                    <!-- Button that triggers file picker -->
                    <button type="button" class="change-name change-name-1 user-pic-btn" id="changePicBtn">
                        Change Picture
                    </button>

                    <!-- Hidden submit button -->
                    <button type="submit" name="update_image" id="submitImageBtn" style="display:none;"></button>

                </div>
                <hr>
                <h5>Reset Password</h5>

                <label>Password</label>
                <input type="password" name="password">

                <label>Retype Password</label>
                <input type="password" name="re_password">

                <button name="update_password" class="change-name">Reset Password</button>

                <hr>
                <h5>Address</h5>

                <label>Address Line 1</label>
                <input type="text" name="address1" value="<?= htmlspecialchars($user['address_line1']) ?>">

                <label>Address Line 2</label>
                <input type="text" name="address2" value="<?= htmlspecialchars($user['address_line2']) ?>">

                <label>City</label>
                <input type="text" name="city" value="<?= htmlspecialchars($user['city']) ?>">

                <label>Province</label>
                <input type="text" name="province" value="<?= htmlspecialchars($user['province']) ?>">

                <button name="update_profile" class="change-name">Update Address</button>

            </form>


            
        </div>
    </div>
    <div class="footer">
        <img src="../Images/Logo.png" alt="logo">
        <p>
        <img src="../Images/time-icon.png" alt="time-icon"> 8:00 AM to 5:00 PM | Monday to Sunday<br>
        <img src="../Images/location-icon.png" alt="location-icon"> 1142 11th Avenue, Unisite Subdivision, Del Pilar, San Fernando <br>
        <img src="../Images/contact-icon.png" alt="contact-icon">  Contact 0917 872 1079 | (02) 7217 3564
        </p>
        <a href="https://www.facebook.com/RolrensLantern"></a> 
        <p>Copyright © 2025 RolRen's Lantern and General Merchandise</p>
    </div>




<script>
document.getElementById("changePicBtn").addEventListener("click", function () {
    document.getElementById("profileInput").click();  // open file picker
});

document.getElementById("profileInput").addEventListener("change", function () {
    if (this.files.length > 0) {
        document.getElementById("submitImageBtn").click(); // auto submit
    }
});
</script>
</body>
</html>