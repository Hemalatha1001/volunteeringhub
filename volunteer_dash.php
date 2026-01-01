<?php
session_start();
if (!isset($_SESSION['volunteer_id'])) {
    header("Location: volunteer_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Volunteer Dashboard</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="dashboard-content">

        <div class="dashboard-card">
            <h3>Welcome 🎉</h3>
            <p>You are successfully logged in as a volunteer.</p>
        </div>

        <div class="dashboard-card">
            <h3>My Profile</h3>
            <p>You can view and update your volunteer details.</p>
        </div>

    </div>

</div>

</body>
</html>
