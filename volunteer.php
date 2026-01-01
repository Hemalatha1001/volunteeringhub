<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

include 'db.php';
$msg = "";

if (isset($_POST['register'])) {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $location = $_POST['location'];

    $stmt = $conn->prepare(
        "INSERT INTO volunteer (name, email, password, location)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $name, $email, $password, $location);

    if ($stmt->execute()) {
        $msg = "Registration successful. Please login.";
    } else {
        $msg = "Email already exists.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<div class="login-wrapper">
<div class="card login-card">

<h2>Volunteer Registration</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="location" placeholder="Location" required>
    <button name="register">Register</button>
</form>

<p><?= $msg ?></p>
<a href="volunteer_login.php">Already registered? Login</a>

</div>
</div>
</body>
</html>
