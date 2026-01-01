<?php
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Community Volunteering Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Community Volunteering Hub</h1>
<p>Find nearby NGOs that need volunteers</p>

<!-- SEARCH BY LOCATION -->
<form method="GET" class="search-box">
    <input type="text" name="location" placeholder="Search by location"
           value="<?php if(isset($_GET['location'])) echo $_GET['location']; ?>">
    <button type="submit">Search</button>
</form>

<!-- NGO LIST -->
<div class="container">
<?php
if (isset($_GET['location']) && $_GET['location'] != "") {
    $location = $_GET['location'];
    $query = "SELECT * FROM ngos WHERE location LIKE '%$location%'";
} else {
    $query = "SELECT * FROM ngos";
}

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="card">
        <h2><?= $row['name']; ?></h2>
        <p><b>Cause:</b> <?= $row['cause']; ?></p>
        <p><b>Location:</b> <?= $row['location']; ?></p>
        <p><b>Volunteers Needed:</b> <?= $row['volunteers_needed']; ?></p>

        <!-- WORKING VOLUNTEER BUTTON -->
        <a href="volunteer.php?ngo=<?= urlencode($row['name']); ?>">
            <button>Volunteer Now</button>
        </a>
    </div>
<?php
    }
} else {
    echo "<p>No NGOs found for this location.</p>";
}
?>
</div>

<!-- ADMIN LINK -->
    <p style="text-align:center;">
        <a href="login.php" class="logout-btn" style="background-color:green;">Admin Login</a>
    
</p>

</body>
</html>
