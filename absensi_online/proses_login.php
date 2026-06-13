<?php
session_start();
include 'includes/koneksi.php';

$email = $_POST['username'];
$password = md5($_POST['password']);

$query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    
    if ($user['role'] == 'mahasiswa') {
        header("Location: dashboard.php");
    } elseif ($user['role'] == 'dosen') {
        header("Location: dashboard_dosen.php");
    } else {
        header("Location: dashboard_admin.php");
    }
    exit();
} else {
    header("Location: index.php?error=1");
    exit();
}
?>