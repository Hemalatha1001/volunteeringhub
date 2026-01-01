<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);

    $stmt = $conn->prepare(
        "SELECT id FROM volunteer WHERE email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        $_SESSION['volunteer_id'] = $row['id'];

        // 🔍 DEBUG (TEMPORARY)
        // var_dump($_SESSION['volunteer_id']); exit;

        header("Location: volunteer_dash.php");
        exit();

    } else {
        $error = "Email not registered";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">
<div class="login-wrapper">
<div class="card login-card">

<h2>Volunteer Login</h2>

<?php if ($error) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit" name="login">Login</button>
</form>

</div>
</div>
</body>
</html>
