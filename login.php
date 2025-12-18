
<?php
session_start();
if (!empty($_SESSION['username'])){
  if($_SESSION['role'] == 'admin'){
    
        header("Location: pages/halamandata.php");
        exit();
  } else {
    
        header("Location: pages/home_user.php");
        exit();
  }
}
include 'db_connect.php'; // nyambungin koneksi database
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Beauty Touch - Login</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="lux-login">

  <div class="lux-login-card">
      <h1>Beauty Touch</h1>
      <p class="tagline">Glow begins with you ✨</p>

      <form action="login_proses.php" method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button class="gold-btn" type="submit">
          LOGIN
        </button>
      </form>
  </div>

</div>
</body>

</html>
