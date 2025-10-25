<?php
session_start();
include('config.php');

// Restrict to staff
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<p class='error'>Access denied. Only staff can access this page.</p>";
    exit;
}

// Handle adding appointment
if (isset($_POST['add_schedule'])) {
    $patient = $_POST['patient_email'];
    $doctor = $_POST['doctor_email'];
    $datetime = $_POST['appointment_datetime'];
    $status = $_POST['status'];
    mysqli_query($conn, "INSERT INTO schedule (patient_email, doctor_email, appointment_datetime, status)
                         VALUES ('$patient', '$doctor', '$datetime', '$status')");
}

// Handle deleting appointment
if (isset($_GET['delete_schedule'])) {
    $id = $_GET['delete_schedule'];
    mysqli_query($conn, "DELETE FROM schedule WHERE id = $id");
}

// Handle adding payment
if (isset($_POST['add_payment'])) {
    $patient = $_POST['patient_email'];
    $amount = $_POST['amount'];
    $date = $_POST['payment_date'];
    mysqli_query($conn, "INSERT INTO payments (patient_email, amount, payment_date)
                         VALUES ('$patient', '$amount', '$date')");
}

// Handle deleting payment
if (isset($_GET['delete_payment'])) {
    $id = $_GET['delete_payment'];
    mysqli_query($conn, "DELETE FROM payments WHERE id = $id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Schedule & Payments</title>
    <link rel="stylesheet" href="assets/staff.css">
</head>
<body>
    <div class="navbar">
    <div>Staff Panel</div>
    <div>
        <a href="staff_home.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="form-container">
    <h2>Schedule Appointment</h2>
    <form method="POST">
        <label>Patient Email:</label>
        <input type="email" name="patient_email" required>

        <label>Doctor Email:</label>
        <input type="email" name="doctor_email" required>

        <label>Appointment Date & Time:</label>
        <input type="datetime-local" name="appointment_datetime" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="scheduled">Scheduled</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>

        <button type="submit" name="add_schedule">Add Appointment</button>
    </form>

    <h3>All Appointments</h3>
    <?php
    $res1 = mysqli_query($conn, "
        SELECT s.*, p.name AS patient_name, d.name AS doctor_name
        FROM schedule s
        LEFT JOIN profile p ON s.patient_email = p.email
        LEFT JOIN profile d ON s.doctor_email = d.email
        ORDER BY appointment_datetime DESC
    ");
    if (mysqli_num_rows($res1) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Patient</th><th>Doctor</th><th>Date & Time</th><th>Status</th><th>Action</th></tr>";
        while ($row = mysqli_fetch_assoc($res1)) {
            echo "<tr>
                    <td>{$row['patient_name']} ({$row['patient_email']})</td>
                    <td>{$row['doctor_name']} ({$row['doctor_email']})</td>
                    <td>{$row['appointment_datetime']}</td>
                    <td>{$row['status']}</td>
                    <td><a href='?delete_schedule={$row['id']}'>Delete</a></td>
                 </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No appointments found.</p>";
    }
    ?>

    <hr>

    <h2>Record Payment</h2>
    <form method="POST">
        <label>Patient Email:</label>
        <input type="email" name="patient_email" required>

        <label>Amount (USD):</label>
        <input type="number" step="0.01" name="amount" required>

        <label>Payment Date:</label>
        <input type="date" name="payment_date" required>

        <button type="submit" name="add_payment">Add Payment</button>
    </form>

    <h3>All Payments</h3>
    <?php
    $res2 = mysqli_query($conn, "
        SELECT p.*, prof.name 
        FROM payments p 
        LEFT JOIN profile prof ON p.patient_email = prof.email 
        ORDER BY payment_date DESC
    ");
    if (mysqli_num_rows($res2) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Patient</th><th>Amount</th><th>Date</th><th>Action</th></tr>";
        while ($row = mysqli_fetch_assoc($res2)) {
            echo "<tr>
                    <td>{$row['name']} ({$row['patient_email']})</td>
                    <td>\${$row['amount']}</td>
                    <td>{$row['payment_date']}</td>
                    <td><a href='?delete_payment={$row['id']}'>Delete</a></td>
                 </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No payments found.</p>";
    }
    ?>
</div>
</body>
</html>
