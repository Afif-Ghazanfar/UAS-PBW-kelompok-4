<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: index.php");
    exit();
}
include 'includes/koneksi.php';
$dosen_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - Absensi Fakultas Ilmu Komputer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f5f7fa;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #800000 0%, #a52a2a 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 215, 0, 0.3);
        }

        .sidebar-header img {
            width: 70px;
            height: auto;
            border-radius: 50%;
            background: white;
            padding: 5px;
            margin-bottom: 15px;
        }

        .sidebar-header h3 {
            font-size: 18px;
        }

        .nav-menu {
            padding: 30px 0;
        }

        .nav-item {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(255, 215, 0, 0.1);
            border-left-color: #FFD700;
        }

        .logout-btn {
            margin: 20px 25px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            text-align: center;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }

        .top-bar {
            background: white;
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .welcome-text h2 {
            color: #800000;
            font-size: 22px;
        }

        .user-badge {
            background: #800000;
            color: white;
            padding: 8px 18px;
            border-radius: 25px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            border-left: 5px solid #FFD700;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            color: #800000;
            font-size: 28px;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #800000;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .badge-hadir {
            background: #4caf50;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .badge-telat {
            background: #ff9800;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .badge-sakit {
            background: #17a2b8;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .badge-izin {
            background: #ffc107;
            color: #333;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .sidebar { width: 80px; }
            .sidebar-header h3, .nav-item span:not(.nav-icon), .logout-btn span:last-child { display: none; }
            .main-content { margin-left: 80px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            
           <img src="public/LogoUnsika.png" alt="Logo">
            <h3>fakultas ilmu komputer Unsika</h3>
        </div>
        <div class="nav-menu">
            <a href="dashboard_dosen.php" class="nav-item active">
                <span></span>
                <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item">
                <span></span>
                <span>Rekap Absensi</span>
            </a>
        </div>
        <a href="logout.php" class="logout-btn">
            <span></span>
            <span>Logout</span>
        </a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="welcome-text">
                <h2>Selamat Datang, <?= $_SESSION['nama'] ?></h2>
                <p>Monitoring kehadiran mahasiswa</p>
            </div>
            <div class="user-badge">Dosen</div>
        </div>

        <?php
        $total_hadir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM absensi a JOIN jadwal j ON a.jadwal_id = j.id JOIN mata_kuliah mk ON j.mk_id = mk.id WHERE mk.dosen_id = $dosen_id AND a.status='hadir'"))['total'];
        $total_telat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM absensi a JOIN jadwal j ON a.jadwal_id = j.id JOIN mata_kuliah mk ON j.mk_id = mk.id WHERE mk.dosen_id = $dosen_id AND a.status='telat'"))['total'];
        $total_sakit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM absensi a JOIN jadwal j ON a.jadwal_id = j.id JOIN mata_kuliah mk ON j.mk_id = mk.id WHERE mk.dosen_id = $dosen_id AND a.status='sakit'"))['total'];
        $total_izin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM absensi a JOIN jadwal j ON a.jadwal_id = j.id JOIN mata_kuliah mk ON j.mk_id = mk.id WHERE mk.dosen_id = $dosen_id AND a.status='izin'"))['total'];
        ?>

        <div class="stats-grid">
            <div class="stat-card"><h3><?= $total_hadir ?></h3><p>Total Hadir</p></div>
            <div class="stat-card"><h3><?= $total_telat ?></h3><p>Total Telat</p></div>
            <div class="stat-card"><h3><?= $total_sakit ?></h3><p>Total Sakit</p></div>
            <div class="stat-card"><h3><?= $total_izin ?></h3><p>Total Izin</p></div>
            <div class="stat-card"><h3><?= $total_hadir + $total_telat + $total_sakit + $total_izin ?></h3><p>Total Absen</p></div>
        </div>

        <div class="table-container">
            <h3 style="color:#800000; margin-bottom:15px;">Rekap Kehadiran Mahasiswa</h3>
            <table>
                <thead>
                    <tr><th>NPM</th><th>Nama</th><th>Mata Kuliah</th><th>Tanggal</th><th>Status</th><th>Waktu</th></tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT u.npm, u.nama, mk.nama_mk, a.tanggal, a.status, a.waktu_absen 
                              FROM absensi a 
                              JOIN users u ON a.user_id = u.id 
                              JOIN jadwal j ON a.jadwal_id = j.id 
                              JOIN mata_kuliah mk ON j.mk_id = mk.id 
                              WHERE mk.dosen_id = $dosen_id 
                              ORDER BY a.tanggal DESC";
                    $result = mysqli_query($conn, $query);
                    if(mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='6' style='text-align:center'>Belum ada data absensi</td></tr>";
                    }
                    while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?= $row['npm'] ?? '-' ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['nama_mk'] ?></td>
                        <td><?= $row['tanggal'] ?></td>
                        <td><span class="badge-<?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                        <td><?= $row['waktu_absen'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>