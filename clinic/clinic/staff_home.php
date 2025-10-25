<?php
session_start();
include('config.php');

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<p class='error'>Access denied. Please login as staff.</p>";
    exit;
}

// Get name from profile
$email = $_SESSION['email'];
$name = "";
$res = mysqli_query($conn, "SELECT name FROM profile WHERE email = '$email'");
if ($row = mysqli_fetch_assoc($res)) {
    $name = $row['name'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Homepage</title>
    <link rel="stylesheet" href="assets/staff.css">
</head>
<body>
    <div class="navbar">
        <div>Welcome, <?php echo $name; ?></div>
        <div>
            <a href="staff_schedul.php">Manage Schedule</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="form-container">
        <h2>Staff Dashboard</h2>
        <p>This is your staff dashboard. From here, you can manage patient appointments and payment records.</p>
    </div>
</body>
</html>
