<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

session_start();
include 'db.php';

/* CHECK ADMIN LOGIN */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* FETCH VOLUNTEERS */
$result = mysqli_query($conn, "SELECT * FROM volunteer");
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Volunteers</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Registered Volunteers</h2>
        <a href="admin.php" class="logout-btn">Back</a>
    </div>

    <div class="dashboard-content">

        <div class="dashboard-card">
            <table width="100%" cellpadding="10">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>

</div>

</body>
</html>
