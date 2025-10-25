<?php
session_start();
include('config.php');

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'doctor') {
    echo "<p class='error'>Access denied. Please login as doctor.</p>";
    exit;
}

$doctor_email = $_SESSION['email'];

// Fetch appointments for this doctor
$q = "SELECT s.*, p.name AS patient_name 
      FROM schedule s 
      LEFT JOIN profile p ON s.patient_email = p.email 
      WHERE s.doctor_email = '$doctor_email' 
      ORDER BY appointment_datetime DESC";
$res = mysqli_query($conn, $q);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <link rel="stylesheet" href="assets/doctor.css">
</head>
<body>
    <div class="navbar">
        <div>Doctor Panel</div>
        <div>
            <a href="doctor_home.php">Home</a>
            <a href="doctor_treatment.php">Add Treatment</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="form-container">
        <h2>My Appointments</h2>
        <?php
        if (mysqli_num_rows($res) > 0) {
            echo "<table>";
            echo "<tr><th>Patient</th><th>Email</th><th>Date & Time</th><th>Status</th></tr>";
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$row['patient_name']}</td>
                        <td>{$row['patient_email']}</td>
                        <td>{$row['appointment_datetime']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No upcoming appointments.</p>";
        }
        ?>
    </div>
</body>
</html>