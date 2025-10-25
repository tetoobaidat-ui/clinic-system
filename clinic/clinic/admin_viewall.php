<?php
session_start();
include('config.php');

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    echo "<p class='error'>Access denied. Only admins can view this page.</p>";
    exit;
}

// Handle deletion
if (isset($_GET['delete_med'])) {
    $med = $_GET['delete_med'];
    mysqli_query($conn, "DELETE FROM medications WHERE med_name = '$med'");
}

if (isset($_GET['delete_insurance'])) {
    $id = $_GET['delete_insurance'];
    mysqli_query($conn, "DELETE FROM insurancecompany WHERE id = $id");
}

if (isset($_GET['delete_user'])) {
    $email = $_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM profile WHERE email = '$email'");
    mysqli_query($conn, "DELETE FROM users WHERE email = '$email'");
}

// Handle adding medication
if (isset($_POST['add_med'])) {
    $name = $_POST['med_name'];
    $dose = $_POST['dosage'];
    mysqli_query($conn, "INSERT INTO medications (med_name, dosage) VALUES ('$name', '$dose')");
}

// Handle adding insurance
if (isset($_POST['add_insurance'])) {
    $cname = $_POST['cname'];
    mysqli_query($conn, "INSERT INTO insurancecompany (cname) VALUES ('$cname')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Management</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <div class="navbar">
    <div>Admin Panel</div>
    <div>
        <a href="admin_home.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="form-container">
    <h2>All Users</h2>
    <?php
    $res1 = mysqli_query($conn, "SELECT * FROM users where role != 'admin'");
    if (mysqli_num_rows($res1) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Email</th><th>Role</th><th>Action</th></tr>";
        while ($row = mysqli_fetch_assoc($res1)) {
            echo "<tr>
                    <td>{$row['email']}</td>
                    <td>{$row['role']}</td>
                    <td><a href='?delete_user={$row['email']}'>Delete</a></td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>

    <h2>Profiles</h2>
    <?php
    $res2 = mysqli_query($conn, "SELECT * FROM profile");
    if (mysqli_num_rows($res2) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>NID</th><th>Name</th><th>Phone</th><th>Email</th><th>DOB</th><th>Insurance</th><th>Notes</th></tr>";
        while ($row = mysqli_fetch_assoc($res2)) {
            echo "<tr>
                    <td>{$row['nid']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['dob']}</td>
                    <td>{$row['insurance']}</td>
                    <td>{$row['notes']}</td>
                 </tr>";
        }
        echo "</table>";
    }
    ?>

    <h2>Treatment Records</h2>
    <?php
    $res3 = mysqli_query($conn, "SELECT * FROM treatment_diagnosis");
    if (mysqli_num_rows($res3) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Patient</th><th>Doctor</th><th>Diagnosis</th><th>Medication</th><th>Treatment</th><th>Date</th></tr>";
        while ($row = mysqli_fetch_assoc($res3)) {
            echo "<tr>
                    <td>{$row['patient_email']}</td>
                    <td>{$row['doctor_email']}</td>
                    <td>{$row['diagnosis']}</td>
                    <td>{$row['med_name']}</td>
                    <td>{$row['treatment']}</td>
                    <td>{$row['treatment_date']}</td>
                 </tr>";
        }
        echo "</table>";
    }
    ?>

    <h2>Medications</h2>
    <form method="POST" style="margin-bottom:10px;">
        <input type="text" name="med_name" placeholder="Medication Name" required>
        <input type="text" name="dosage" placeholder="Dosage" required>
        <button type="submit" name="add_med">Add Medication</button>
    </form>
    <?php
    $res4 = mysqli_query($conn, "SELECT * FROM medications");
    if (mysqli_num_rows($res4) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Name</th><th>Dosage</th><th>Action</th></tr>";
        while ($row = mysqli_fetch_assoc($res4)) {
            echo "<tr>
                    <td>{$row['med_name']}</td>
                    <td>{$row['dosage']}</td>
                    <td><a href='?delete_med={$row['med_name']}'>Delete</a></td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>

    <h2>Insurance Companies</h2>
    <form method="POST" style="margin-bottom:10px;">
        <input type="text" name="cname" placeholder="Company Name" required>
        <button type="submit" name="add_insurance">Add Company</button>
    </form>
    <?php
    $res5 = mysqli_query($conn, "SELECT * FROM insurancecompany");
    if (mysqli_num_rows($res5) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Action</th></tr>";
        while ($row = mysqli_fetch_assoc($res5)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['cname']}</td>
                    <td><a href='?delete_insurance={$row['id']}'>Delete</a></td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>
</div>
</body>
</html>
