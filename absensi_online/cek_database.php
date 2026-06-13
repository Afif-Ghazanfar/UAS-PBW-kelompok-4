<?php
include 'includes/koneksi.php';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Cek Database - Absensi Fakultas Ilmu Komputer</title>
    <style>
        * { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f5f7fa; padding: 20px; }
        h1 { color: #800000; border-bottom: 3px solid #FFD700; display: inline-block; padding-bottom: 5px; }
        h2 { background: #800000; color: white; padding: 10px; border-radius: 10px; margin-top: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th { background: #FFD700; color: #800000; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; background: white; }
        .summary { background: white; padding: 15px; border-radius: 10px; margin: 20px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .badge-mahasiswa { background: #4caf50; color: white; }
        .badge-dosen { background: #ff9800; color: white; }
        .badge-admin { background: #f44336; color: white; }
        .password-cell { background: #fff3e0; font-weight: bold; font-family: monospace; }
    </style>
</head>
<body>

<h1>CEK DATABASE ABSENSI FAKULTAS ILMU KOMPUTER</h1>
<div class=''>
</div>";

// ============================================
// 1. CEK TABEL USERS
// ============================================
echo "<h2>1. DAFTAR USER</h2>";

$query = "SELECT id, email, npm, nama, role, jurusan, tgl_lahir, password_asli FROM users ORDER BY role, nama";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<p class='error'>Error: " . mysqli_error($conn) . "</p>";
} else {
    echo "<table border='1'>";
    echo "<tr><th>No</th><th>Email</th><th>Password Asli</th><th>NPM</th><th>Nama</th><th>Role</th><th>Jurusan</th><th>Tgl Lahir</th></tr>";
    
    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='8' style='text-align:center; color:red;'>Tidak Ada Data User! Database kosong.</td></tr>";
    } else {
        $no = 1;
        $total_mhs = 0;
        $total_dosen = 0;
        $total_admin = 0;
        
        while($row = mysqli_fetch_assoc($result)) {
            $role_class = '';
            $password_asli = $row['password_asli'] ?? '???';
            
            if($row['role'] == 'mahasiswa') { 
                $role_class = 'badge-mahasiswa'; 
                $total_mhs++; 
            } elseif($row['role'] == 'dosen') { 
                $role_class = 'badge-dosen'; 
                $total_dosen++; 
            } else { 
                $role_class = 'badge-admin'; 
                $total_admin++; 
            }
            
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . ($row['email'] ?? '-') . "</td>";
            echo "<td class='password-cell'>" . $password_asli . "</td>";
            echo "<td>" . ($row['npm'] ?? '-') . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td><span class='badge $role_class'>" . $row['role'] . "</span></td>";
            echo "<td>" . ($row['jurusan'] ?? '-') . "</td>";
            echo "<td>" . ($row['tgl_lahir'] ?? '-') . "</td>";
            echo "</tr>";
        }
        
        $total_user = $total_mhs + $total_dosen + $total_admin;
        echo "<tr style='background:#f0f0f0; font-weight:bold;'>";
        echo "<td colspan='8'>Total User: $total_user | Mahasiswa: $total_mhs | Dosen: $total_dosen | Admin: $total_admin</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// ============================================
// 2. CEK TABEL MATA KULIAH
// ============================================
echo "<h2>2. DAFTAR MATA KULIAH</h2>";

$query_mk = "SELECT mk.*, u.nama as dosen_nama 
             FROM mata_kuliah mk 
             LEFT JOIN users u ON mk.dosen_id = u.id AND u.role = 'dosen'
             ORDER BY mk.kode_mk";
$result_mk = mysqli_query($conn, $query_mk);

echo "<table border='1'>";
echo "<tr><th>No</th><th>Kode MK</th><th>Nama Mata Kuliah</th><th>Semester</th><th>Dosen Pengajar</th></tr>";

if (mysqli_num_rows($result_mk) == 0) {
    echo "<tr><td colspan='5' style='text-align:center; color:red;'>Tidak Ada Data Mata Kuliah!</td></tr>";
} else {
    $no = 1;
    while($row = mysqli_fetch_assoc($result_mk)) {
        $dosen_info = ($row['dosen_nama']) ? $row['dosen_nama'] : "Belum ditentukan";
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $row['kode_mk'] . "</td>";
        echo "<td>" . $row['nama_mk'] . "</td>";
        echo "<td>" . $row['semester'] . "</td>";
        echo "<td>" . $dosen_info . "</td>";
        echo "</tr>";
    }
    echo "<tr style='background:#f0f0f0;'><td colspan='5'>Total Mata Kuliah: " . mysqli_num_rows($result_mk) . "</td></tr>";
}
echo "</table>";

// ============================================
// 3. CEK TABEL JADWAL
// ============================================
echo "<h2>3. DAFTAR JADWAL</h2>";

$query_jadwal = "SELECT j.id, j.hari, j.jam_mulai, j.jam_selesai, j.ruangan, j.jurusan, mk.kode_mk, mk.nama_mk 
                 FROM jadwal j 
                 JOIN mata_kuliah mk ON j.mk_id = mk.id 
                 ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), j.jam_mulai";
$result_jadwal = mysqli_query($conn, $query_jadwal);

echo "<table border='1'>";
echo "<tr><th>No</th><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Mata Kuliah</th><th>Ruangan</th><th>Jurusan</th></tr>";

if (mysqli_num_rows($result_jadwal) == 0) {
    echo "<tr><td colspan='7' style='text-align:center; color:red;'>Tidak Ada Data Jadwa!</td></tr>";
} else {
    $no = 1;
    while($row = mysqli_fetch_assoc($result_jadwal)) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $row['hari'] . "</td>";
        echo "<td>" . date('H:i', strtotime($row['jam_mulai'])) . "</td>";
        echo "<td>" . date('H:i', strtotime($row['jam_selesai'])) . "</td>";
        echo "<td>" . $row['kode_mk'] . " - " . $row['nama_mk'] . "</td>";
        echo "<td>" . $row['ruangan'] . "</td>";
        echo "<td>" . ($row['jurusan'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "<tr style='background:#f0f0f0;'><td colspan='7'>Total Jadwal: " . mysqli_num_rows($result_jadwal) . "</td></tr>";
}
echo "</table>";

// ============================================
// 4. CEK TABEL ABSENSI
// ============================================
echo "<h2>4. DAFTAR ABSENSI</h2>";

$query_absen = "SELECT a.id, a.tanggal, a.waktu_absen, a.status, a.ip_address, u.nama as mahasiswa, mk.nama_mk 
                FROM absensi a 
                JOIN users u ON a.user_id = u.id 
                JOIN jadwal j ON a.jadwal_id = j.id 
                JOIN mata_kuliah mk ON j.mk_id = mk.id 
                ORDER BY a.tanggal DESC, a.waktu_absen DESC";
$result_absen = mysqli_query($conn, $query_absen);

echo "<table border='1'>";
echo "<tr><th>No</th><th>Tanggal</th><th>Waktu</th><th>Mahasiswa</th><th>Mata Kuliah</th><th>Status</th><th>IP Address</th></tr>";

if (mysqli_num_rows($result_absen) == 0) {
    echo "<tr><td colspan='7' style='text-align:center; color:orange;'>Belum Ada Data Absensi</td></tr>";
} else {
    $no = 1;
    $total_hadir = 0;
    $total_telat = 0;
    $total_sakit = 0;
    $total_izin = 0;
    while($row = mysqli_fetch_assoc($result_absen)) {
        if($row['status'] == 'hadir') $total_hadir++;
        if($row['status'] == 'telat') $total_telat++;
        if($row['status'] == 'sakit') $total_sakit++;
        if($row['status'] == 'izin') $total_izin++;
        
        $status_color = 'orange';
        if($row['status'] == 'hadir') $status_color = 'green';
        if($row['status'] == 'sakit') $status_color = 'blue';
        if($row['status'] == 'izin') $status_color = 'purple';
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $row['tanggal'] . "</td>";
        echo "<td>" . $row['waktu_absen'] . "</td>";
        echo "<td>" . $row['mahasiswa'] . "</td>";
        echo "<td>" . $row['nama_mk'] . "</td>";
        echo "<td style='color:$status_color; font-weight:bold;'>" . strtoupper($row['status']) . "</td>";
        echo "<td>" . ($row['ip_address'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "<tr style='background:#f0f0f0;'><td colspan='7'>Total Absensi: " . mysqli_num_rows($result_absen) . " | ✅ Hadir: $total_hadir | ⏰ Telat: $total_telat | 🤒 Sakit: $total_sakit | 📝 Izin: $total_izin</td></tr>";
}
echo "</table>";

echo "</body></html>";
?>