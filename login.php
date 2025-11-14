<?php include 'db.php'; session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Login • Portfolio</title>
<link rel="stylesheet" href="style.css">
<style>
.login-box{
  background: rgba(255,255,255,0.18);
  backdrop-filter: blur(15px);
  padding: 35px;
  width:350px;
  border-radius:18px;
  text-align:center;
  color:white;
  box-shadow:0 10px 28px rgba(0,0,0,0.25);
}

.login-box h2{
  margin-bottom:18px;
  font-size:28px;
  font-weight:600;
}

/* Inputs */
.login-box input{
  width:100%;
  padding:12px;
  margin:10px 0;
  border:none;
  border-radius:8px;
  outline:none;
  font-size:15px;
  background: rgba(255,255,255,0.5);
  color:#222;
}

/* Button */
.login-box button{
  width:100%;
  padding:12px;
  border:none;
  background:white;
  color:#333;
  border-radius:8px;
  cursor:pointer;
  font-weight:bold;
  font-size:15px;
  margin-top:10px;
  transition:0.25s;
}

.login-box button:hover{
  transform:translateY(-3px);
  box-shadow:0 8px 18px rgba(255,255,255,0.4);
}

.login-box a{
  color:#fff;
  text-decoration:underline;
  font-size:14px;
}
</style>
</head>


<body>

<!-- ✅ Center -->
<div style="display:flex;justify-content:center;align-items:center;height:100vh;">

<div class="login-box">

<h2>Welcome Back 👋</h2>

<?php
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user['email'];
        header("Location: profile.php");
        exit();
    } else {
        echo "<p style='color:#ffb3b3;'>Invalid email or password ❌</p>";
    }
}
?>

<form method="post">
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit" name="login">Login</button>
</form>

<p style="margin-top:12px;">New user? <a href="register.php">Register</a></p>

</div>

</div>

</body>
</html>
