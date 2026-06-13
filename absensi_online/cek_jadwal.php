<?php
include 'includes/koneksi.php';

$today = date('l');
$hari_indonesia = [
    'Monday' => 'Senin', 
    'Tuesday' => 'Selasa', 
    'Wednesday' => 'Rabu', 
    'Thursday' => 'Kamis', 
    'Friday' => 'Jumat', 
    'Saturday' => 'Sabtu', 
    'Sunday' => 'Minggu'
];
$hari_ini = $hari_indonesia[$today];

echo "<h1 style='color:#800000'>Cek Jadwal Hari Ini: $hari_ini</h1>";
echo "<p>Tanggal: " . date('Y-m-d') . "</p>";
echo "<p>Waktu Sekarang: " . date('H:i:s') . "</p>";

// Cek semua jadwal di database
$query_all = "SELECT j.*, mk.nama_mk FROM jadwal j JOIN mata_kuliah mk ON j.mk_id = mk.id";
$all = mysqli_query($conn, $query_all);

echo "<h2>Semua Jadwal di Database:</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse:collapse'>";
echo "<tr style='background:#800000; color:white'><th>ID</th><th>Mata Kuliah</th><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Ruangan</th><th>Jurusan</th></tr>";

while($row = mysqli_fetch_assoc($all)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['nama_mk'] . "</td>";
    echo "<td>" . $row['hari'] . "</td>";
    echo "<td>" . $row['jam_mulai'] . "</td>";
    echo "<td>" . $row['jam_selesai'] . "</td>";
    echo "<td>" . $row['ruangan'] . "</td>";
    echo "<td>" . ($row['jurusan'] ?? '-') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Cek jadwal untuk hari ini
$query_hari_ini = "SELECT j.*, mk.nama_mk FROM jadwal j 
                   JOIN mata_kuliah mk ON j.mk_id = mk.id 
                   WHERE j.hari = '$hari_ini'";
$hari_ini_result = mysqli_query($conn, $query_hari_ini);

echo "<h2>Jadwal untuk Hari $hari_ini:</h2>";
if(mysqli_num_rows($hari_ini_result) == 0) {
    echo "<p style='color:red'>TIDAK ADA JADWAL untuk hari $hari_ini</p>";
} else {
    echo "<table border='1' cellpadding='10' style='border-collapse:collapse'>";
    echo "<tr style='background:#FFD700'><th>Mata Kuliah</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Ruangan</th><th>Jurusan</th></tr>";
    while($row = mysqli_fetch_assoc($hari_ini_result)) {
        echo "<tr>";
        echo "<td>" . $row['nama_mk'] . "</td>";
        echo "<td>" . $row['jam_mulai'] . "</td>";
        echo "<td>" . $row['jam_selesai'] . "</td>";
        echo "<td>" . $row['ruangan'] . "</td>";
        echo "<td>" . ($row['jurusan'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Rekomendasi
echo "<h2>Solusi:</h2>";
if(mysqli_num_rows($hari_ini_result) == 0) {
    echo "<p>Hari ini ($hari_ini) tidak ada jadwal. Coba login besok atau:</p>";
    echo "<ul>";
    echo "<li>Ganti tanggal di komputer Anda ke hari yang ada jadwal (Senin-Jumat)</li>";
    echo "<li>Atau tambah jadwal untuk hari ini melalui SQL</li>";
    echo "</ul>";
} else {
    echo "<p>Ada jadwal hari ini! Silakan login sebagai mahasiswa untuk absen.</p>";
}
?>