<?php
session_start();
include 'db.php';

/* Display errors for debugging */
ini_set('display_errors', 1);
error_reporting(E_ALL);

/* Check Admin Session */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* Add NGO */
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cause = mysqli_real_escape_string($conn, $_POST['cause']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $volunteers = (int)$_POST['volunteers_needed'];

    $sql = "INSERT INTO ngo (name, cause, location, volunteers_needed) 
            VALUES ('$name', '$cause', '$location', $volunteers)";
    if (!mysqli_query($conn, $sql)) {
        die("Insert failed: " . mysqli_error($conn));
    }
    header("Location: manage_ngo.php");
    exit();
}

/* Delete NGO */
if (isset($_GET['delete_name']) && isset($_GET['delete_location'])) {
    $name = mysqli_real_escape_string($conn, $_GET['delete_name']);
    $location = mysqli_real_escape_string($conn, $_GET['delete_location']);

    $sql = "DELETE FROM ngo WHERE name='$name' AND location='$location'";
    mysqli_query($conn, $sql);
    header("Location: manage_ngo.php");
    exit();
}

/* Edit NGO - Fetch Data */
$edit_row = null;
if (isset($_GET['edit_name']) && isset($_GET['edit_location'])) {
    $name = mysqli_real_escape_string($conn, $_GET['edit_name']);
    $location = mysqli_real_escape_string($conn, $_GET['edit_location']);

    $res = mysqli_query($conn, "SELECT * FROM ngo WHERE name='$name' AND location='$location'");
    $edit_row = mysqli_fetch_assoc($res);
}

/* Update NGO */
if (isset($_POST['edit'])) {
    $old_name = mysqli_real_escape_string($conn, $_POST['old_name']);
    $old_location = mysqli_real_escape_string($conn, $_POST['old_location']);

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cause = mysqli_real_escape_string($conn, $_POST['cause']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $volunteers = (int)$_POST['volunteers_needed'];

    $sql = "UPDATE ngo SET name='$name', cause='$cause', location='$location', volunteers_needed=$volunteers
            WHERE name='$old_name' AND location='$old_location'";
    mysqli_query($conn, $sql);
    header("Location: manage_ngo.php");
    exit();
}

/* Fetch all NGOs */
$result = mysqli_query($conn, "SELECT * FROM ngo ORDER BY name ASC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage NGOs</title>
    <style>/* ===== BODY ===== */
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f0f2f5;
    margin: 0;
    padding: 0;
}

/* ===== DASHBOARD CONTAINER ===== */
.dashboard-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
}

/* ===== HEADER ===== */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.dashboard-header h2 {
    margin: 0;
    color: #333;
}
.logout-btn {
    text-decoration: none;
    background: rgba(56, 25, 231, 1);
    color: #fff;
    padding: 10px 18px;
    border-radius: 6px;
    font-weight: bold;
    transition: 0.3s;
}
.logout-btn:hover {
    background: rgba(31, 0, 230, 1);
}

/* ===== CARDS ===== */
.dashboard-card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}
.dashboard-card h3 {
    margin-top: 0;
    color: #0a8a1fff;
}

/* ===== FORM INPUTS ===== */
.dashboard-card form input {
    display: block;
    width: 95%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

/* ===== BUTTONS ===== */
.dashboard-btn {
    display: inline-block;
    padding: 10px 18px;
    background: #0a9f30ff;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    margin-top: 10px;
    cursor: pointer;
    border: none;
    transition: 0.3s;
}
.dashboard-btn:hover {
    background: hsla(115, 89%, 31%, 1.00);
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border: 1px solid #ddd;
    text-align: center;
    padding: 8px;
    font-size: 14px;
}
th {
    background: hsla(129, 88%, 32%, 1.00);
    color: white;
}
a {
    text-decoration: none;
    color: hsla(132, 93%, 32%, 1.00);
    font-weight: bold;
}
a:hover {
    color: hsla(120, 81%, 32%, 1.00);
}
</style>
</head>
<body>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Manage NGOs</h2>
        <a href="admin.php" class="logout-btn">Back</a>
    </div>

    <div class="dashboard-content">

        <!-- ADD / EDIT FORM -->
        <div class="dashboard-card">
            <h3><?= $edit_row ? 'Edit NGO' : 'Add New NGO'; ?></h3>
            <form method="POST">
                <?php if($edit_row){ ?>
                    <input type="hidden" name="old_name" value="<?= $edit_row['name']; ?>">
                    <input type="hidden" name="old_location" value="<?= $edit_row['location']; ?>">
                <?php } ?>
                <input type="text" name="name" placeholder="NGO Name" value="<?= $edit_row['name'] ?? ''; ?>" required>
                <input type="text" name="cause" placeholder="Cause" value="<?= $edit_row['cause'] ?? ''; ?>" required>
                <input type="text" name="location" placeholder="Location" value="<?= $edit_row['location'] ?? ''; ?>" required>
                <input type="number" name="volunteers_needed" placeholder="Volunteers Needed" value="<?= $edit_row['volunteers_needed'] ?? ''; ?>" required>
                <button class="dashboard-btn" name="<?= $edit_row ? 'edit' : 'add'; ?>">
                    <?= $edit_row ? 'Update NGO' : 'Add NGO'; ?>
                </button>
                <?php if($edit_row){ ?>
                    <a href="manage_ngo.php" class="dashboard-btn" style="background:#888;">Cancel</a>
                <?php } ?>
            </form>
        </div>

        <!-- VIEW EXISTING NGOS -->
        <div class="dashboard-card">
            <h3>Existing NGOs</h3>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Cause</th>
                    <th>Location</th>
                    <th>Volunteers Needed</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['cause']); ?></td>
                    <td><?= htmlspecialchars($row['location']); ?></td>
                    <td><?= $row['volunteers_needed']; ?></td>
                    <td>
                        <a href="manage_ngo.php?edit_name=<?= urlencode($row['name']); ?>&edit_location=<?= urlencode($row['location']); ?>">Edit</a> |
                        <a href="manage_ngo.php?delete_name=<?= urlencode($row['name']); ?>&delete_location=<?= urlencode($row['location']); ?>" onclick="return confirm('Delete this NGO?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>

</body>
</html>
