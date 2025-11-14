<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Register • Portfolio</title>
<link rel="stylesheet" href="style.css">
<style>
.register-box{
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(14px);
  padding: 35px;
  width:380px;
  border-radius:14px;
  text-align:center;
  color:white;
  box-shadow:0 8px 25px rgba(0,0,0,0.25);
}
.register-box input,
.register-box button{
  width:100%;
  padding:12px;
  margin:10px 0;
  border:none;
  border-radius:6px;
  font-size:15px;
}
.register-box button{
  background:white;
  color:#333;
  cursor:pointer;
  font-weight:bold;
}
</style>
</head>


<body>

<div class="container" style="display:flex;justify-content:center;align-items:center;min-height:100vh;">

<div class="register-box">
<h2>Create Account ✨</h2>

<?php
if(isset($_POST['register'])){
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $workplace = $_POST['workplace'];
  $position = $_POST['position'];
  $experience = $_POST['experience'];
  $location = $_POST['location'];

  $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  if(mysqli_num_rows($check)>0){
      echo "<p style='color:#ffb3b3;'>Email already registered ❗</p>";
  } else {
      mysqli_query($conn, "INSERT INTO users(username,email,password,workplace,position,experience,location) 
      VALUES('$username','$email','$password','$workplace','$position','$experience','$location')");
      
      echo "<p style='color:#b3ffb3;'>Registration Successful ✅ <a href='login.php'>Login</a></p>";
  }
}
?>

<form method="post">
  <input type="text" name="username" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email Address" required>
  <input type="password" name="password" placeholder="Create Password" required>

  <input type="text" name="workplace" placeholder="Workplace (e.g., TCS)" required>
  <input type="text" name="position" placeholder="Position / Role (e.g., Analyst)" required>
  <input type="text" name="experience" placeholder="Experience (e.g., 2 Years)" required>
  <input type="text" name="location" placeholder="Location (e.g., Kolkata)" required>

  <button type="submit" name="register">Register</button>
</form>

<p style="margin-top:12px;">Already have an account? <a href="login.php">Login</a></p>

</div>

</div>

</body>
</html>
