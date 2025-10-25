<?php
session_start();
include('config.php');

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'patient') {
    echo "<p class='error'>Access denied. Please login as a patient.</p>";
    exit;
}

// Get name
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
    <title>Patient Homepage</title>
    <link rel="stylesheet" href="assets/patient.css">
</head>
<body>
    <div class="navbar">
        <div>Welcome, <?php echo $name; ?></div>
        <div>
            <a href="patient_treatment_dis.php">My Treatments</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="form-container">
        <h2>Patient Dashboard</h2>
        <p>This is your personal dashboard. From here, you can view your medical treatment history and manage your account.</p>
    </div>
</body>
</html>
