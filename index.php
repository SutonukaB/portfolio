<!DOCTYPE html>
<html>
<head>
<title>Welcome • Portfolio System</title>
<link rel="stylesheet" href="style.css">
<style>
.welcome-box{
  background: rgba(255,255,255,0.17);
  backdrop-filter: blur(12px);
  padding: 40px 45px;
  width: 380px;
  border-radius: 18px;
  text-align: center;
  color: white;
  box-shadow: 0 10px 28px rgba(0,0,0,0.25);
}

/* Buttons */
.welcome-box a{
  display:inline-block;
  background:white;
  color:#333;
  padding:12px 28px;
  margin: 10px;
  border-radius:8px;
  text-decoration:none;
  font-weight:bold;
  transition:0.25s;
}
.welcome-box a:hover{
  transform:translateY(-3px);
  box-shadow:0 8px 18px rgba(255,255,255,0.4);
}
</style>
</head>

<body>

<!-- ✅ Center everything -->
<div style="display:flex;justify-content:center;align-items:center;height:100vh;">

<div class="welcome-box">
  <h1>Welcome 👋</h1>
  <p>Create an account to get started or login if you already have one.</p>

  <a href="register.php">Register</a>
  <a href="login.php">Login</a>
</div>

</div>

</body>
</html>
