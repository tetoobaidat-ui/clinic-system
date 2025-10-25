<?php
session_start();
include('config.php');

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'doctor') {
    echo "<p class='error'>Access denied.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Homepage</title>
    <link rel="stylesheet" href="assets/doctor.css">
</head>
<body>
    <div class="navbar">
        <div>Welcome, Dr. <?php echo $_SESSION['email']; ?></div>
        <div>
            <a href="doctor_treatment.php">Add Treatment</a>
            <a href="doctor_viewschedules.php">View Schedules</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="form-container">
        <h2>Doctor Dashboard</h2>
        <p>Use the navigation to add treatments or log out. More features can be added here.</p>
    </div>
</body>
</html>
