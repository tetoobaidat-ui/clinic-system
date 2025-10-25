<?php
session_start();
include('config.php');

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'patient') {
	echo "<p class='error'>Access denied. Please login as a patient.</p>";
	exit;
}

$email = $_SESSION['email'];
$name = "";

// Get patient name from profile
$q1 = "SELECT name FROM profile WHERE email = '$email'";
$res1 = mysqli_query($conn, $q1);
if ($row = mysqli_fetch_assoc($res1)) {
	$name = $row['name'];
}

// Get treatment records
$q2 = "SELECT * FROM treatment_diagnosis WHERE patient_email = '$email'";
$res2 = mysqli_query($conn, $q2);
?>

<!DOCTYPE html>
<html>
<head>
	<title>My Treatments</title>
	<link rel="stylesheet" href=" assets/patient.css">
</head>
<body>
	<div class="navbar">
    <div>Welcome, <?php echo $name; ?></div>
    <div>
        <a href="patient_home.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="form-container">
	<h2>Treatment History for <?php echo $name; ?></h2>
	<?php
	if (mysqli_num_rows($res2) > 0) {
		echo "<table border='1' cellpadding='10'>";
		echo "<tr>
				<th>Doctor e-mail</th>
				<th>Diagnosis</th>
				<th>Medication</th>
				<th>Treatment</th>
				<th>Date</th>
			  </tr>";
		while ($row = mysqli_fetch_assoc($res2)) {
			echo "<tr>";
			echo "<td>" . $row['doctor_email'] . "</td>";
			echo "<td>" . $row['diagnosis'] . "</td>";
			echo "<td>" . $row['med_name'] . "</td>";
			echo "<td>" . $row['treatment'] . "</td>";
			echo "<td>" . $row['treatment_date'] . "</td>";
			echo "</tr>";
		}
		echo "</table>";
	} else {
		echo "<p>No treatment records found.</p>";
	}
	?>
</div>
</body>
</html>