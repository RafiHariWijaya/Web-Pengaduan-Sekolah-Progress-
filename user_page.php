<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: linear-gradient(to right, #e2e2e2, #c9d6ff);">
    <nav>
        <div class="user-img">
            <img src="user.png" id="photo">
        </div>
        <h3>Welcome, <span><?= $_SESSION['name']; ?></span></h3>
        <div class="line"></div>
        <div class="slide">
            <h2>MUSAKA</h2>
            <div class="line-2"></div>
            <ul>
                <p><b>USER</b></p>
                <li><a href="#">My Profile</a></li>
                <li><a href="#">Update Profile</a></li>
                <div class="line-3"></div>
                <p><b>REPORT FORM</b></p>
                <li><a href="#">Report</a></li>
                <div class="line-3"></div>
                <li><a href="#">Log Out</a></li>
            </ul>
        </div>
    </nav>
    <div class="box">
        <p>This is an <span>user</span> page</p>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>
    <script src="script.js"></script>
</body>
</html>