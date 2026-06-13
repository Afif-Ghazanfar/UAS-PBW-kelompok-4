<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: index.php");
    exit();
}
include 'includes/koneksi.php';
$user_id = $_SESSION['user_id'];
$nama_mahasiswa = $_SESSION['nama'];

// Ambil jurusan mahasiswa
$query_jurusan = "SELECT jurusan FROM users WHERE id = $user_id";
$result_jurusan = mysqli_query($conn, $query_jurusan);
$jurusan_mahasiswa = mysqli_fetch_assoc($result_jurusan)['jurusan'];

// Hari ini dalam bahasa Indonesia
$today = date('l');
$hari_indonesia = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
$hari_ini = $hari_indonesia[$today];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Absensi fakultas ilmu komputer Unsika</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; min-height: 100vh; background: #f5f7fa; }
        
        /* SIDEBAR */
        .sidebar { width: 280px; background: linear-gradient(135deg, #800000 0%, #a52a2a 100%); color: white; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px 25px; text-align: center; border-bottom: 1px solid rgba(255, 215, 0, 0.3); }
        .sidebar-header img { width: 70px; border-radius: 50%; background: white; padding: 5px; margin-bottom: 15px; }
        .sidebar-header h3 { font-size: 18px; }
        .nav-menu { padding: 20px 0; }
        .nav-item { padding: 12px 25px; display: flex; align-items: center; gap: 12px; color: white; text-decoration: none; border-left: 3px solid transparent; transition: all 0.3s; }
        .nav-item:hover, .nav-item.active { background: rgba(255, 215, 0, 0.1); border-left-color: #FFD700; }
        .logout-btn { margin: 20px 25px; padding: 12px; background: rgba(255,255,255,0.1); border-radius: 10px; text-align: center; color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; }
        
        /* MAIN CONTENT */
        .main-content { flex: 1; margin-left: 280px; padding: 30px; }
        .top-bar { background: white; padding: 20px 25px; border-radius: 15px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .welcome-text h2 { color: #800000; font-size: 22px; }
        .user-badge { background: #800000; color: white; padding: 8px 18px; border-radius: 25px; }
        
        /* STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; border-left: 5px solid #FFD700; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card h3 { color: #800000; font-size: 32px; }
        
        /* JADWAL CARD */
        .schedule-card { background: white; border-radius: 15px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #f0f0f0; }
        .mk-name { font-size: 18px; font-weight: bold; color: #800000; margin-bottom: 8px; }
        .mk-detail { color: #666; font-size: 14px; margin-bottom: 15px; }
        .btn-absen { background: linear-gradient(135deg, #28a745, #1e7e34); color: white; padding: 12px 24px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-absen:hover { transform: scale(1.02); background: #1e7e34; }
        .absen-status { display: inline-block; padding: 10px 18px; border-radius: 10px; font-size: 14px; font-weight: bold; }
        .status-sudah { background: #d4edda; color: #155724; }
        
        /* WEEK SCHEDULE */
        .week-schedule { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-top: 20px; }
        .day-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .day-header { background: #800000; color: white; padding: 12px; text-align: center; font-weight: bold; }
        .day-header.today { background: #FFD700; color: #800000; }
        .day-body { padding: 15px; min-height: 200px; }
        .day-schedule-item { padding: 8px 0; border-bottom: 1px solid #f0f0f0; font-size: 13px; }
        .no-schedule { color: #999; text-align: center; padding: 15px 0; }
        
        @media (max-width: 768px) { .sidebar { width: 80px; } .main-content { margin-left: 80px; } .stats-grid { grid-template-columns: 1fr; } .week-schedule { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="public/LogoUnsika.png" alt="Logo">
            <h3>fakultas ilmu komputer Unsika</h3>
        </div>
        <div class="nav-menu">
            <a href="dashboard.php" class="nav-item active"><span></span><span>Dashboard</span></a>
            <a href="#" class="nav-item"><span></span><span>Jadwal Saya</span></a>
            <a href="#" class="nav-item"><span></span><span>Riwayat Absen</span></a>
        </div>
        <a href="logout.php" class="logout-btn"><span></span><span>Logout</span></a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="welcome-text">
                <h2>Selamat Datang, <?= $nama_mahasiswa ?></h2>
                <p>Jurusan: <?= $jurusan_mahasiswa ?> | Hari ini: <?= $hari_ini ?></p>
            </div>
            <div class="user-badge">Mahasiswa</div>
        </div>

        <?php
        // Statistik kehadiran
        $hadir = 0; $telat = 0; $sakit = 0; $izin = 0;
        $query_stat = "SELECT status, COUNT(*) as jml FROM absensi WHERE user_id = $user_id GROUP BY status";
        $stat = mysqli_query($conn, $query_stat);
        while($row = mysqli_fetch_assoc($stat)){
            if($row['status'] == 'hadir') $hadir = $row['jml'];
            if($row['status'] == 'telat') $telat = $row['jml'];
            if($row['status'] == 'sakit') $sakit = $row['jml'];
            if($row['status'] == 'izin') $izin = $row['jml'];
        }
        ?>

        <div class="stats-grid">
            <div class="stat-card"><h3><?= $hadir ?></h3><p>Total Hadir</p></div>
            <div class="stat-card"><h3><?= $telat ?></h3><p>Total Telat</p></div>
            <div class="stat-card"><h3><?= $sakit ?></h3><p>Total Sakit</p></div>
            <div class="stat-card"><h3><?= $izin ?></h3><p>Total Izin</p></div>
            <div class="stat-card"><h3><?= $hadir + $telat + $sakit + $izin ?></h3><p>Total Kehadiran</p></div>
        </div>

        <!-- JADWAL HARI INI -->
        <h3 style="color: #800000; margin-bottom: 20px;">Jadwal Hari Ini (<?= $hari_ini ?>)</h3>
        
        <?php
        $query_today = "SELECT j.id, mk.nama_mk, j.jam_mulai, j.jam_selesai, j.ruangan 
                        FROM jadwal j 
                        JOIN mata_kuliah mk ON j.mk_id = mk.id 
                        WHERE j.hari = '$hari_ini' AND j.jurusan = '$jurusan_mahasiswa'
                        ORDER BY j.jam_mulai";
        $jadwal_today = mysqli_query($conn, $query_today);

        if(mysqli_num_rows($jadwal_today) == 0) {
            echo "<div class='schedule-card'>📌 Tidak ada jadwal untuk hari ini</div>";
        } else {
            while($row = mysqli_fetch_assoc($jadwal_today)):
                // CEK APAKAH SUDAH ABSEN HARI INI UNTUK JADWAL INI
                $cek_absen = mysqli_query($conn, "SELECT * FROM absensi WHERE user_id=$user_id AND jadwal_id=" . $row['id'] . " AND tanggal=CURDATE()");
                $sudah_absen = mysqli_num_rows($cek_absen) > 0;
                $data_absen = $sudah_absen ? mysqli_fetch_assoc($cek_absen) : null;
        ?>
            <div class="schedule-card">
                <div class="mk-name"><?= $row['nama_mk'] ?></div>
                <div class="mk-detail">
                    <?= date('H:i', strtotime($row['jam_mulai'])) ?> - <?= date('H:i', strtotime($row['jam_selesai'])) ?> | <?= $row['ruangan'] ?>
                </div>
                <?php if($sudah_absen): ?>
                    <span class="absen-status status-sudah">Status hari ini: <?= strtoupper($data_absen['status']) ?></span>
                <?php else: ?>
                    <a href="absen.php?jadwal_id=<?= $row['id'] ?>&status=hadir" class="btn-absen" onclick="return confirm('Ambil absen hadir sekarang?')">Hadir</a>
                    <a href="absen.php?jadwal_id=<?= $row['id'] ?>&status=sakit" class="btn-absen" style="background: linear-gradient(135deg, #17a2b8, #117a8b);" onclick="return confirm('Ajukan status sakit?')">Sakit</a>
                    <a href="absen.php?jadwal_id=<?= $row['id'] ?>&status=izin" class="btn-absen" style="background: linear-gradient(135deg, #ffc107, #d39e00); color:#333;" onclick="return confirm('Ajukan status izin?')">Izin</a>
                <?php endif; ?>
            </div>
        <?php endwhile; } ?>

        <!-- SEMUA JADWAL MINGGUAN -->
        <h3 style="color: #800000; margin: 30px 0 20px 0;">Seluruh Jadwal Perkuliahan (<?= $jurusan_mahasiswa ?>)</h3>
        
        <div class="week-schedule">
            <?php
            $hari_urutan = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            $query_all = "SELECT j.hari, mk.nama_mk, j.jam_mulai, j.jam_selesai, j.ruangan 
                          FROM jadwal j 
                          JOIN mata_kuliah mk ON j.mk_id = mk.id 
                          WHERE j.jurusan = '$jurusan_mahasiswa'
                          ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), j.jam_mulai";
            $all_jadwal = mysqli_query($conn, $query_all);
            
            $jadwal_by_hari = [];
            while($row = mysqli_fetch_assoc($all_jadwal)) {
                $jadwal_by_hari[$row['hari']][] = $row;
            }
            
            foreach($hari_urutan as $hari):
                $is_today = ($hari == $hari_ini);
            ?>
            <div class="day-card">
                <div class="day-header <?= $is_today ? 'today' : '' ?>">
                    <?= $hari ?>
                    <?php if($is_today): ?><?php endif; ?>
                </div>
                <div class="day-body">
                    <?php if(isset($jadwal_by_hari[$hari]) && count($jadwal_by_hari[$hari]) > 0): ?>
                        <?php foreach($jadwal_by_hari[$hari] as $jadwal): ?>
                            <div class="day-schedule-item">
                                <strong><?= $jadwal['nama_mk'] ?></strong><br>
                                <?= date('H:i', strtotime($jadwal['jam_mulai'])) ?> - <?= date('H:i', strtotime($jadwal['jam_selesai'])) ?><br>
                                <small><?= $jadwal['ruangan'] ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-schedule">Tidak ada jadwal</div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>