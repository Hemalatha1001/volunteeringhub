<?php
// 🔍 ENABLE ERROR DISPLAY (DEBUG MODE)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

$msg = "";

if (isset($_POST['reset'])) {

    $username = trim($_POST['username']);
    $answer   = trim($_POST['answer']);
    $newpass  = trim($_POST['newpass']);

    // Fetch security answer from DB
    $stmt = $conn->prepare("SELECT security_answer FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        // 🔍 DEBUG OUTPUT (TEMPORARY)
        /*
        echo "<pre>";
        var_dump("INPUT ANSWER:", $answer);
        var_dump("DB ANSWER:", $row['security_answer']);
        echo "</pre>";
        exit;
        */

        // ✅ CASE-INSENSITIVE + SPACE-SAFE CHECK
        if (strcasecmp(trim($answer), trim($row['security_answer'])) === 0) {

            $hash = password_hash($newpass, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE admin SET password = ? WHERE username = ?"
            );
            $update->bind_param("ss", $hash, $username);
            $update->execute();

            $msg = "<p class='success'>Password reset successful!</p>";

        } else {
            $msg = "<p class='error'>Incorrect security answer</p>";
        }

    } else {
        $msg = "<p class='error'>Username not found</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

<div class="login-wrapper">
    <div class="card login-card">
        <h2>Forgot Password</h2>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>

            <p><b>Security Question:</b><br>What is your favorite color?</p>

            <input type="text" name="answer" placeholder="Answer" required>
            <input type="password" name="newpass" placeholder="New Password" required>

            <button type="submit" name="reset">Reset Password</button>
        </form>

        <?= $msg ?>

        <p style="text-align:center;">
            <a href="login.php" class="logout-btn" style="background-color:green;">Back to Login</a>
        </p>
    </div>
</div>

</body>
</html>
