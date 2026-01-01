<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare(
        "SELECT password FROM admin WHERE username = ?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $username;
            header("Location: admin.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }

    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

<h1>Community Volunteering Hub</h1>
<p>Administrator Login</p>

<div class="login-wrapper">
<div class="card login-card">

    <h2>Admin Login</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p style="text-align:center;">
    <a href="forgot_password.php" class="logout-btn" style="background-color:green;">Forgot Password?</a>
            
    </p>

</div>
</div>

</body>
</html>
