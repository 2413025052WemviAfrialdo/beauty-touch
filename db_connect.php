<?php
$servername = "sql207.infinityfree.com";
$username = "if0_40667436";
$password = "JtKHuFNTq4xKk"; 
$dbname = "if0_40667436_beautytouch";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
