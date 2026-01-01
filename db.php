<?php
$conn = mysqli_connect("localhost", "root", "", "volunteering_hub");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
