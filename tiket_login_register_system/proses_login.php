<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']); // Gunakan MD5 sesuai dengan register

$query = "SELECT * FROM users WHERE username=? AND password=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $data = $result->fetch_assoc();

    // Simpan ke session
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['username'] = $data['username'];

    header("Location: tiket.php");
    exit;
} else {
    echo "<script>alert('Username atau Password salah'); window.location='login.html';</script>";
}
?>
