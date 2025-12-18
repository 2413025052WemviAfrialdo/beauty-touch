<?php
session_start();
include 'db_connect.php';  // gunakan koneksi hosting

// ambil input
$username = $_POST['username'];
$password = $_POST['password'];

/* -------------------------
   1. Cek ADMIN dulu
---------------------------*/
$sql_admin = "SELECT * FROM users WHERE username='$username'";
$admin = $conn->query($sql_admin);

if ($admin->num_rows > 0) {
    $row = $admin->fetch_assoc();
    
    if ($password == $row['password']) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = 'admin';
        header("Location: pages/halamandata.php");
        exit();
    }
}

/* -------------------------
   2. Cek USER biasa
---------------------------*/
$sql_user = "SELECT * FROM users_asli WHERE username='$username'";
$user = $conn->query($sql_user);

if ($user->num_rows > 0) {
    $row = $user->fetch_assoc();
    
    if ($password == $row['password']) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = 'user';
        header("Location: pages/home_user.php");
        exit();
    }
}

/* -------------------------
   3. Kalau keduanya gagal
---------------------------*/
echo "<script>
alert('Username atau password salah!');
window.location.href='login.php';
</script>";
?>
