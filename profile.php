<?php 
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";
$email = $_SESSION['user'];

// Fetch all user details
$sql = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($sql);

$username   = $user['username'];
$workplace  = $user['workplace'];
$position   = $user['position'];
$experience = $user['experience'];
$location   = $user['location'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body{
  background: linear-gradient(135deg, #110046, #0074ff);
  font-family: Poppins, sans-serif;
  margin:0;
}

/* Logout button */
.logout-top{
  position: absolute;
  top: 20px;
  right: 25px;
  background: rgba(255,255,255,0.35);
  padding: 8px 16px;
  border-radius: 10px;
  color: #fff;
  font-weight: bold;
  text-decoration: none;
  backdrop-filter: blur(8px);
  transition: 0.3s;
}
.logout-top:hover{
  background: rgba(255,255,255,0.6);
  transform: translateY(-2px);
}

/* Center container */
.wrapper{
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

.card{
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(14px);
  padding:45px;
  width:520px;
  border-radius:22px;
  text-align:center;
  color:white;
  box-shadow:0 12px 40px rgba(0,0,0,0.45);
  border:1px solid rgba(255,255,255,0.35);
}

/* ✅ Neon Name */
.card h2{
  margin-bottom:12px;
  font-size:29px;
  font-weight:700;
  color:#ffffff;
  text-shadow: 
      0 0 10px #ffffff,
      0 0 18px #8bbaff,
      0 0 35px #559dff;
}

/* ✅ Neon Detail Boxes Grid */
.info-grid{
  display:grid;
  grid-template-columns: repeat(2, 1fr);
  gap:14px;
  margin:25px 0;
}

.info-box{
  background: rgba(255,255,255,0.22);
  padding:16px;
  border-radius:14px;
  text-align:center;
  backdrop-filter:blur(12px);
  border:1px solid rgba(255,255,255,0.35);
  transition:0.3s;
}
.info-box:hover{
  transform:translateY(-5px);
  box-shadow:0 0 15px rgba(255,255,255,0.7);
}

.info-box span{
  display:block;
  font-size:13px;
  opacity:0.85;
  color:#e5e5e5;
}

/* ✅ Neon Text Visible */
.info-box p{
  margin-top:6px;
  font-size:17px;
  font-weight:600;
  color:#ffffff;
  text-shadow:
     0 0 6px #ffffff,
     0 0 14px #8cb8ff,
     0 0 28px #5aa1ff;
}

/* ✅ Quotation Neon */
.quote{
  font-size:16px;
  font-style:italic;
  margin:20px 0;
  color:#ffffff;
  text-shadow:0 0 8px rgba(255,255,255,0.9);
}
</style>
</head>

<body>

<a href="logout.php" class="logout-top">Logout</a>

<div class="wrapper">
<div class="card">

<h2>Hello, <?php echo $username; ?> 👋</h2>

<div class="info-grid">
  <div class="info-box">
    <span>Workplace</span>
    <p><?php echo $workplace; ?></p>
  </div>
  <div class="info-box">
    <span>Position</span>
    <p><?php echo $position; ?></p>
  </div>
  <div class="info-box">
    <span>Experience</span>
    <p><?php echo $experience; ?></p>
  </div>
  <div class="info-box">
    <span>Location</span>
    <p><?php echo $location; ?></p>
  </div>
</div>

<p class="quote">"Your journey is unique. Keep going — progress is progress."</p>

</div>
</div>

</body>
</html>
