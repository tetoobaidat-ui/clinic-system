<?php 
session_start(); 
include('head.php'); 
include('config.php'); 
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="">
</head>
<body>
<div class="form-container">
<?php
if (isset($_POST['s'])) {
  $email = $_POST['uname'];
  $password = md5($_POST['upass']);
  $role = $_POST['role'];

  $q = "SELECT * FROM users WHERE email = '$email' AND role = '$role'";
  $results = mysqli_query($conn, $q);
  $row = mysqli_fetch_assoc($results);

  if (!$row) {
    echo "<p class='error'>❌ Incorrect email or role.</p>";
  } else {
    if ($row['md5password'] === $password) {
      // Set session
      $_SESSION['email'] = $row['email'];
      $_SESSION['role'] = $row['role'];

      // Redirect based on role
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
      echo "<p class='error'>❌ Incorrect password!</p>";
    }
  }
  mysqli_close($conn);
}
?>

<form method="post" action="">
  <h2>Login</h2>
  <label for="uname"><b>Email</b></label>
  <input type="text" name="uname" id="uname" required>

  <label for="upass"><b>Password</b></label>
  <input type="password" name="upass" id="upass" required>

  <label for="role"><b>Role</b></label>
  <select name="role" id="role" required>
    <option value="">Select Role</option>
    <option value="admin">Admin</option>
    <option value="doctor">Doctor</option>
    <option value="patient">Patient</option>
    <option value="staff">Staff</option>
  </select>

  <button type="submit" name="s" class="btn">Login</button>
  <p class="login-link">Don't have an account? <a href="signup.php">Sign up</a></p>
</form>
</div>
</body>
</html>