<?php 
session_start(); 
include('config.php'); 

if ($_SESSION['role'] !== 'doctor') {
    echo "Access denied";
    exit;
}

$message = "";

if (isset($_POST['add'])) {
	$pid = $_POST['pid'];
	$diagnosis = $_POST['diagnosis'];
	$treatment = $_POST['treatment'];
	$date = $_POST['date'];
	$med = $_POST['med'];

	$q = "INSERT INTO treatment_diagnosis (patient_email, doctor_email, diagnosis, med_name, treatment, treatment_date)
		  VALUES ('$pid', '$_SESSION[email]', '$diagnosis', '$med', '$treatment', '$date')";
	
	if (mysqli_query($conn, $q)) {
		$message = "✅ Treatment record added successfully.";
	} else {
		$message = "❌ Error: " . mysqli_error($conn);
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Add Treatment</title>
	<link rel="stylesheet" href="assets/doctor.css">
</head>
<body>
	<div class="navbar">
    <div>Dr. <?php echo $_SESSION['email']; ?></div>
    <div>
        <a href="doctor_home.php">Home</a>
		<a href="doctor_viewschedules.php">View Schedules</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="form-container">
	<h2>Add Treatment Diagnosis</h2>

	<?php if ($message) echo "<p class='info'>$message</p>"; ?>

	<form method="post">
		<label>Patient Email</label>
		<input type="email" name="pid" required>

		<label>Diagnosis</label>
		<input type="text" name="diagnosis" required>

		<label>Medication</label>
		<select name="med" required>
			<option value="">Select Medication</option>
			<?php 
			$q = "SELECT med_name FROM medications";
			$res = mysqli_query($conn, $q);
			while($row = mysqli_fetch_assoc($res)) {
				echo "<option value='{$row['med_name']}'>{$row['med_name']}</option>";
			}
			?>
		</select>

		<label>Treatment</label>
		<input type="text" name="treatment" required>

		<label>Date</label>
		<input type="date" name="date" required>

		<button type="submit" name="add" class="btn">Add History</button>
	</form>
</div>
</body>
</html>