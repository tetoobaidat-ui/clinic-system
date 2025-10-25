<?php 
session_start();
include('head.php'); 
include('config.php'); 

$flag = 0;
$message = "";

function checkPasswords($str1, $str2){
	return $str1 === $str2 ? 1 : 2;
}

if (isset($_POST['s'])) {
	$flag = checkPasswords($_POST['psw'], $_POST['psw-repeat']);

	if ($flag === 1) {
		$nid = $_POST['nid'];
		$uname = $_POST['uname'];
		$phone = $_POST['phone'];
		$email = $_POST['email'];
		$dob = $_POST['dob'];
		$insurance = $_POST['ins'];
		$notes = $_POST['notes'];
		$role = $_POST['role'];
		$pass = md5($_POST['psw']);

		// Insert into users table
		$q1 = "INSERT INTO users (email, md5password, role) VALUES ('$email', '$pass', '$role')";
		mysqli_query($conn, $q1);
	

		// Insert into profile table
		$q2 = "INSERT INTO `profile` (`nid`, `name`, `phone`, `email`, `dob`, `insurance`, `notes`) 
			   VALUES ('$nid', '$uname', '$phone', '$email', '$dob', '$insurance', '$notes')";
		mysqli_query($conn, $q2);


		// Store role and redirect
		$_SESSION['email'] = $email;
		$_SESSION['role'] = $role;

		switch ($role) {
                case 'admin':
                    header("Location: admin_home.php");
                    break;
                case 'doctor':
                    header("Location: doctor_home.php");
                    break;
                case 'staff':
                    header("Location: staff_home.php");
                    break;
                case 'patient':
                    header("Location: patient_home.php");
                    break;
                default:
                    echo "<p class='error'>Unknown role</p>";
            }
		exit;
	} else {
		$message = "❌ Passwords do not match.";
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Register</title>
	<link rel="stylesheet" href="assets/style.css">
</head>
<body>
	<div class="form-container">
		<form method="POST" action="">
			<h2>Register Account</h2>
			<p>Please fill in this form to create an account.</p>
			<hr>

			<?php if ($message) echo "<p class='error'>$message</p>"; ?>

			<label>Name</label>
			<input type="text" name="uname" required>

			<label>National ID</label>
			<input type="text" name="nid" required>

			<label>Phone</label>
			<input type="text" name="phone" required>

			<label>Date of Birth</label>
			<input type="date" name="dob" required>

			<label>Email</label>
			<input type="email" name="email" required>

			<label>Password</label>
			<input type="password" name="psw" required>

			<label>Repeat Password</label>
			<input type="password" name="psw-repeat" required>

			<label>Sign up as</label>
			<select name="role" required>
				<option value="">Select Role</option>
				<option value="doctor">Doctor</option>
				<option value="patient">Patient</option>
				<option value="admin">Admin</option>
				<option value="staff">Staff</option>
			</select>

			<label>Insurance Company</label>
			<select name="ins" required>
				<?php
					$q = "SELECT * FROM insurancecompany";
					$results = mysqli_query($conn, $q);
					while($row = mysqli_fetch_assoc($results)) {
						echo "<option value='{$row['id']}'>{$row['cname']}</option>";
					}
				?>
			</select>

			<label>Notes</label>
			<textarea name="notes" rows="4" placeholder="Any additional information..."></textarea>

			<p>By creating an account you agree to our <a href="#">Terms & Privacy</a>.</p>
			<button type="submit" name="s" class="btn">Register</button>
			<p class="login-link">Already have an account? <a href="login.php">Sign in</a>.</p>
		</form>
	</div>
</body>
</html>