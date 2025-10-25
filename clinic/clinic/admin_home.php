<?php
session_start();
include('config.php');

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    echo "<p class='error'>Access denied.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Homepage</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <div class="navbar">
        <div>Welcome, <?php echo $_SESSION['email']; ?> (Admin)</div>
        <div>
            <a href="admin_viewall.php">View All</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="form-container">
        <h2>Admin Dashboard</h2>
        <p>Use the links above to manage users, medications, appointments, and payments.</p>
    </div>
</body>
</html>
