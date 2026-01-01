<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

/* CHECK ADMIN LOGIN */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Admin Dashboard</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="dashboard-content">

        <div class="dashboard-card">
            <h3>Welcome Admin 👋</h3>
            <p>You are successfully logged in.</p>
        </div>

        <div class="dashboard-card">
            <h3>Manage NGOs</h3>
            <p>Add, edit, or delete NGOs.</p>
            <a href="manage_ngo.php" class="dashboard-btn">Manage NGOs</a>
        </div>

        <div class="dashboard-card">
            <h3>View Volunteers</h3>
            <p>See registered volunteers.</p>
            <a href="view_volunteers.php" class="dashboard-btn">View Volunteers</a>
        </div>
        <div class="dashboard-card">
    <h3>Volunteers</h3>
    <a href="manage_volunteers.php" class="dashboard-btn">Manage Volunteers</a>
</div>


    </div>

</div>

</body>
</html>
