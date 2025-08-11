<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

// Cek apakah username sudah digunakan
$query = "SELECT * FROM users WHERE username=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan. Silakan pilih yang lain.'); window.location='register.html';</script>";
} else {
    $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $insert->bind_param("ss", $username, $password);
    $insert->execute();
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.html';</script>";
}
?>
