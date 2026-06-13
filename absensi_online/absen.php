<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: index.php");
    exit();
}
include 'includes/koneksi.php';

$user_id = (int) $_SESSION['user_id'];
$jadwal_id = isset($_GET['jadwal_id']) ? (int) $_GET['jadwal_id'] : 0;
$ip = $_SERVER['REMOTE_ADDR'];
$waktu = date('H:i:s');
$tanggal = date('Y-m-d');
$lokasi = "Kampus UNSIKA";

$status = isset($_GET['status']) ? strtolower($_GET['status']) : 'hadir';
$status_diizinkan = ['hadir', 'sakit', 'izin'];

if (!in_array($status, $status_diizinkan)) {
    echo "<script>alert('Status absensi tidak valid!'); window.location='dashboard.php';</script>";
    exit;
}

if ($jadwal_id <= 0) {
    echo "<script>alert('Jadwal tidak valid!'); window.location='dashboard.php';</script>";
    exit;
}

$cek = mysqli_query($conn, "SELECT * FROM absensi WHERE user_id=$user_id AND jadwal_id=$jadwal_id AND tanggal='$tanggal'");
if(mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Anda sudah mengisi status untuk jadwal ini hari ini!'); window.location='dashboard.php';</script>";
    exit;
}

$query = "INSERT INTO absensi (user_id, jadwal_id, tanggal, waktu_absen, status, lokasi, ip_address) 
          VALUES ($user_id, $jadwal_id, '$tanggal', '$waktu', '$status', '$lokasi', '$ip')";

if(mysqli_query($conn, $query)){
    echo "<script>alert('Status berhasil disimpan: " . strtoupper($status) . "'); window.location='dashboard.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan status, coba lagi'); window.location='dashboard.php';</script>";
}
?>
