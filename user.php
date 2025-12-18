<?php
include 'db_connect.php'; 
?>

<?php
// 1. Koneksi ke database )
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "beautytouch"; /

$conn = new mysqli($servername, $username, $password, $dbname);

// 2️. Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 3️. Data user yang mau ditambah 
$user = "wemvi";
$pass = "2413025052";

// 4️. Hash password biar aman
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

// 5️. Masukkan ke tabel users
$sql = "INSERT INTO users (username, password) VALUES ('$user', '$hashed_pass')";

if ($conn->query($sql) === TRUE) {
    echo "✅ User berhasil ditambahkan ke database!";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
