<?php
session_start();
include 'db.php';

/* Display errors for debugging */
ini_set('display_errors', 1);
error_reporting(E_ALL);

/* Check admin login */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* Update volunteer */
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hashed password
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $sql = "UPDATE volunteer SET name='$name', email='$email', password='$password', location='$location' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: manage_volunteers.php");
    exit();
}

/* Delete volunteer */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM volunteer WHERE id=$id");
    header("Location: manage_volunteers.php");
    exit();
}

/* Fetch volunteer for editing */
$edit_vol = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM volunteer WHERE id=$id");
    $edit_vol = mysqli_fetch_assoc($res);
}

/* Fetch all volunteers */
$result = mysqli_query($conn, "SELECT * FROM volunteer ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Volunteers</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; background:#f0f2f5; margin:0; padding:0; }
        .dashboard-container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        .dashboard-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .dashboard-header h2 { margin:0; color:#333; }
        .logout-btn { text-decoration:none; background:#ff4d4d; color:#fff; padding:10px 18px; border-radius:6px; font-weight:bold; }
        .logout-btn:hover { background:#e60000; }
        .dashboard-card { background:#fff; border-radius:10px; padding:20px; margin-bottom:20px; box-shadow:0 5px 15px rgba(0,0,0,0.08); }
        .dashboard-card h3 { margin-top:0; color:#007bff; }
        .dashboard-card form input { display:block; width:95%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc; font-size:14px; }
        .dashboard-btn { display:inline-block; padding:10px 18px; background:#007bff; color:#fff; text-decoration:none; border-radius:6px; margin-top:10px; cursor:pointer; border:none; transition:0.3s; }
        .dashboard-btn:hover { background:#0056b3; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #ddd; text-align:center; padding:8px; }
        th { background:#007bff; color:white; }
        a { text-decoration:none; color:#007bff; font-weight:bold; }
        a:hover { color:#0056b3; }
    </style>
</head>
<body>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Manage Volunteers</h2>
        <a href="admin.php" class="logout-btn">Back</a>
    </div>

    <div class="dashboard-card">
        <h3><?= $edit_vol ? 'Edit Volunteer' : 'Select a volunteer to edit'; ?></h3>
        <?php if($edit_vol){ ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_vol['id']; ?>">
            <input type="text" name="name" placeholder="Name" value="<?= $edit_vol['name']; ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= $edit_vol['email']; ?>" required>
            <input type="text" name="password" placeholder="New Password" required>
            <input type="text" name="location" placeholder="Location" value="<?= $edit_vol['location']; ?>" required>
            <button class="dashboard-btn" name="update">Update Volunteer</button>
            <a href="manage_volunteers.php" class="dashboard-btn" style="background:#888;">Cancel</a>
        </form>
        <?php } else { ?>
            <p>Click "Edit" in the table below to update volunteer details.</p>
        <?php } ?>
    </div>

    <div class="dashboard-card">
        <h3>Existing Volunteers</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Location</th>
                <th>Action</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['location']); ?></td>
                <td>
                    <a href="manage_volunteers.php?edit=<?= $row['id']; ?>">Edit</a> |
                    <a href="manage_volunteers.php?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this volunteer?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
