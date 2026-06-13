<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
include 'includes/koneksi.php';

// Menentukan tab aktif saat ini
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'mahasiswa';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Absensi Fakultas Ilmu Komputer</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; min-height: 100vh; background: #f0f2f5; }

        /* SIDEBAR */
        .sidebar { width: 260px; background: linear-gradient(135deg, #800000 0%, #6b0000 100%); color: white; position: fixed; height: 100vh; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 25px 20px; text-align: center; border-bottom: 1px solid rgba(255, 215, 0, 0.3); }
        .sidebar-header img { width: 70px; border-radius: 50%; background: white; padding: 5px; margin-bottom: 15px; }
        .sidebar-header h3 { font-size: 18px; margin-bottom: 5px; }
        .sidebar-header p { font-size: 12px; opacity: 0.8; }
        .nav-menu { padding: 20px 0; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 12px; color: white; text-decoration: none; transition: all 0.3s; font-size: 15px; }
        .nav-item:hover { background: rgba(255, 215, 0, 0.15); }
        .logout-btn { margin: 20px; padding: 12px; background: rgba(255,255,255,0.1); border-radius: 10px; text-align: center; color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; transition: all 0.3s; }
        .logout-btn:hover { background: rgba(255,255,255,0.2); }

        /* MAIN CONTENT */
        .main-content { flex: 1; margin-left: 260px; padding: 25px; }

        /* TOP BAR */
        .top-bar { background: white; padding: 20px 25px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .welcome-text h2 { color: #800000; font-size: 20px; margin-bottom: 5px; }
        .welcome-text p { color: #666; font-size: 13px; }
        .user-badge { background: #800000; color: white; padding: 8px 20px; border-radius: 25px; font-size: 14px; font-weight: bold; }

        /* MENU BUTTONS */
        .menu-buttons { display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
        .menu-btn { padding: 12px 25px; border: none; border-radius: 10px; font-size: 15px; font-weight: bold; cursor: pointer; transition: all 0.3s; }
        .menu-btn.mahasiswa { background: #28a745; color: white; }
        .menu-btn.dosen { background: #fd7e14; color: white; }
        .menu-btn.mk { background: #007bff; color: white; }
        .menu-btn.jadwal { background: #6f42c1; color: white; }
        .menu-btn:hover { transform: translateY(-2px); opacity: 0.9; }

        /* CARDS */
        .card { background: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .card h3 { color: #800000; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #ffc107; display: inline-block; font-size: 18px; }

        /* FORM STYLE */
        .form-grid { display: grid; grid-template-columns: 140px 1fr; gap: 15px; align-items: center; margin-bottom: 20px; }
        .form-grid label { font-weight: bold; color: #333; }
        .form-grid input, .form-grid select { padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; width: 100%; max-width: 350px; }
        .form-grid input:focus, .form-grid select:focus { outline: none; border-color: #800000; }
        .btn-submit { background: #800000; color: white; padding: 10px 25px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: bold; margin-top: 10px; transition: all 0.3s; }
        .btn-submit:hover { background: #a52a2a; transform: scale(1.02); }
        .btn-cancel { background: #6c757d; color: white; padding: 10px 25px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold; margin-left: 10px; display: inline-block; transition: all 0.3s; }
        .btn-cancel:hover { background: #5a6268; }

        /* TABLE STYLE */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #800000; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f9f9f9; }
        .btn-edit { background: #ffc107; color: #333; padding: 5px 12px; border-radius: 5px; text-decoration: none; margin-right: 5px; display: inline-block; font-size: 12px; font-weight: bold; }
        .btn-delete { background: #dc3545; color: white; padding: 5px 12px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 12px; font-weight: bold; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545; }

        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .main-content { margin-left: 70px; }
            .sidebar-header h3, .sidebar-header p, .nav-item span:last-child { display: none; }
            .form-grid { grid-template-columns: 1fr; gap: 5px; }
            .form-grid label { margin-top: 10px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="public/LogoUnsika.png" alt="Logo UNSIKA">
            <h3>Admin</h3>
            <p>FIKOM UNSIKA</p>
        </div>
        <div class="nav-menu">
            <a href="dashboard_admin.php" class="nav-item"><span></span><span>Dashboard</span></a>
            <a href="cek_database.php" class="nav-item"><span></span><span>Cek Database</span></a>
        </div>
        <a href="logout.php" class="logout-btn"><span></span><span>Logout</span></a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="welcome-text">
                <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?></h2>
                <p>Administrator - Mengelola Data Sistem Absensi</p>
            </div>
            <div class="user-badge">Admin</div>
        </div>

        <div class="menu-buttons">
            <button class="menu-btn mahasiswa" onclick="showMenu('mahasiswa')">Mahasiswa</button>
            <button class="menu-btn dosen" onclick="showMenu('dosen')">Dosen</button>
            <button class="menu-btn mk" onclick="showMenu('mata_kuliah')">Mata Kuliah</button>
            <button class="menu-btn jadwal" onclick="showMenu('jadwal')">Jadwal</button>
        </div>

        <?php
        // ==================== PROSES CRUD (CREATE, UPDATE, DELETE) ====================
        
        // HAPUS DATA
        if (isset($_GET['hapus_mahasiswa'])) {
            $id = $_GET['hapus_mahasiswa'];
            mysqli_query($conn, "DELETE FROM absensi WHERE user_id = $id");
            mysqli_query($conn, "DELETE FROM users WHERE id = $id");
            echo "<div class='alert-success'>Mahasiswa berhasil dihapus!</div>";
            echo "<script>setTimeout(function(){ window.location.href = 'dashboard_admin.php?tab=mahasiswa'; }, 1000);</script>";
        }
        if (isset($_GET['hapus_dosen'])) {
            $id = $_GET['hapus_dosen'];
            mysqli_query($conn, "UPDATE mata_kuliah SET dosen_id = NULL WHERE dosen_id = $id");
            mysqli_query($conn, "DELETE FROM users WHERE id = $id");
            echo "<div class='alert-success'>Dosen berhasil dihapus!</div>";
            echo "<script>setTimeout(function(){ window.location.href = 'dashboard_admin.php?tab=dosen'; }, 1000);</script>";
        }
        if (isset($_GET['hapus_mk'])) {
            $id = $_GET['hapus_mk'];
            mysqli_query($conn, "DELETE FROM mata_kuliah WHERE id=$id");
            echo "<div class='alert-success'>Mata kuliah berhasil dihapus!</div>";
            echo "<script>setTimeout(function(){ window.location.href = 'dashboard_admin.php?tab=mata_kuliah'; }, 1000);</script>";
        }
        if (isset($_GET['hapus_jadwal'])) {
            $id = $_GET['hapus_jadwal'];
            mysqli_query($conn, "DELETE FROM jadwal WHERE id=$id");
            echo "<div class='alert-success'>Jadwal berhasil dihapus!</div>";
            echo "<script>setTimeout(function(){ window.location.href = 'dashboard_admin.php?tab=jadwal'; }, 1000);</script>";
        }

        // TAMBAH DATA
        if (isset($_POST['tambah_mahasiswa'])) {
            $email = $_POST['email']; $npm = $_POST['npm']; $nama = $_POST['nama']; $jurusan = $_POST['jurusan'];
            $pass_asli = substr($npm, -4); $pass_md5 = md5($pass_asli); $tgl_lahir = $_POST['tgl_lahir'] ?: 'NULL';
            $query = "INSERT INTO users (email, npm, nama, password, password_asli, role, jurusan, tgl_lahir) VALUES ('$email', '$npm', '$nama', '$pass_md5', '$pass_asli', 'mahasiswa', '$jurusan', '$tgl_lahir')";
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Mahasiswa berhasil ditambahkan!</div>";
        }
        if (isset($_POST['tambah_dosen'])) {
            $email = $_POST['email']; $nama = $_POST['nama']; $jurusan = $_POST['jurusan'];
            $pass_asli = $_POST['password']; $pass_md5 = md5($pass_asli);
            $query = "INSERT INTO users (email, nama, password, password_asli, role, jurusan) VALUES ('$email', '$nama', '$pass_md5', '$pass_asli', 'dosen', '$jurusan')";
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Dosen berhasil ditambahkan!</div>";
        }
        if (isset($_POST['tambah_mk'])) {
            $kode_mk = $_POST['kode_mk']; $nama_mk = $_POST['nama_mk']; $semester = $_POST['semester']; $dosen_id = $_POST['dosen_id'] ?: 'NULL';
            $query = "INSERT INTO mata_kuliah (kode_mk, nama_mk, semester, dosen_id) VALUES ('$kode_mk', '$nama_mk', '$semester', $dosen_id)";
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Mata kuliah berhasil ditambahkan!</div>";
        }
        if (isset($_POST['tambah_jadwal'])) {
            $mk_id = $_POST['mk_id']; $hari = $_POST['hari']; $jam_mulai = $_POST['jam_mulai']; $jam_selesai = $_POST['jam_selesai'];
            $ruangan = $_POST['ruangan']; $jurusan = $_POST['jurusan'];
            $query = "INSERT INTO jadwal (mk_id, hari, jam_mulai, jam_selesai, ruangan, jurusan) VALUES ('$mk_id', '$hari', '$jam_mulai', '$jam_selesai', '$ruangan', '$jurusan')";
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Jadwal berhasil ditambahkan!</div>";
        }

        // UPDATE DATA
        if (isset($_POST['update_mahasiswa'])) {
            $id = $_POST['id']; $email = $_POST['email']; $npm = $_POST['npm']; $nama = $_POST['nama']; $jurusan = $_POST['jurusan'];
            $pass_asli = substr($npm, -4); $pass_md5 = md5($pass_asli); $tgl_lahir = $_POST['tgl_lahir'] ?: 'NULL';
            $query = "UPDATE users SET email='$email', npm='$npm', nama='$nama', jurusan='$jurusan', tgl_lahir='$tgl_lahir', password='$pass_md5', password_asli='$pass_asli' WHERE id=$id";
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Data Mahasiswa berhasil diperbarui!</div>";
        }
        if (isset($_POST['update_dosen'])) {
            $id = $_POST['id']; $email = $_POST['email']; $nama = $_POST['nama']; $jurusan = $_POST['jurusan'];
            if(!empty($_POST['password'])) {
                $pass_asli = $_POST['password']; $pass_md5 = md5($pass_asli);
                $query = "UPDATE users SET email='$email', nama='$nama', jurusan='$jurusan', password='$pass_md5', password_asli='$pass_asli' WHERE id=$id";
            } else {
                $query = "UPDATE users SET email='$email', nama='$nama', jurusan='$jurusan' WHERE id=$id";
            }
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Data Dosen berhasil diperbarui!</div>";
        }
        if (isset($_POST['update_mk'])) {
            $id = $_POST['id']; $kode_mk = $_POST['kode_mk']; $nama_mk = $_POST['nama_mk']; $semester = $_POST['semester']; $dosen_id = $_POST['dosen_id'] ?: 'NULL';
            $query = "UPDATE mata_kuliah SET kode_mk='$kode_mk', nama_mk='$nama_mk', semester='$semester', dosen_id=$dosen_id WHERE id=$id";
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Data Mata Kuliah berhasil diperbarui!</div>";
        }
        if (isset($_POST['update_jadwal'])) {
            $id = $_POST['id']; $mk_id = $_POST['mk_id']; $hari = $_POST['hari']; $jam_mulai = $_POST['jam_mulai']; $jam_selesai = $_POST['jam_selesai']; $ruangan = $_POST['ruangan']; $jurusan = $_POST['jurusan'];
            $query = "UPDATE jadwal SET mk_id='$mk_id', hari='$hari', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai', ruangan='$ruangan', jurusan='$jurusan' WHERE id=$id";
            if (mysqli_query($conn, $query)) echo "<div class='alert-success'>Data Jadwal berhasil diperbarui!</div>";
        }

        // AMBIL DATA UNTUK EDIT
        $edit_mhs = null; $edit_dsn = null; $edit_mk = null; $edit_jdw = null;
        if(isset($_GET['edit_mahasiswa'])){
            $q = mysqli_query($conn, "SELECT * FROM users WHERE id=".$_GET['edit_mahasiswa']);
            $edit_mhs = mysqli_fetch_assoc($q);
        }
        if(isset($_GET['edit_dosen'])){
            $q = mysqli_query($conn, "SELECT * FROM users WHERE id=".$_GET['edit_dosen']);
            $edit_dsn = mysqli_fetch_assoc($q);
        }
        if(isset($_GET['edit_mk'])){
            $q = mysqli_query($conn, "SELECT * FROM mata_kuliah WHERE id=".$_GET['edit_mk']);
            $edit_mk = mysqli_fetch_assoc($q);
        }
        if(isset($_GET['edit_jadwal'])){
            $q = mysqli_query($conn, "SELECT * FROM jadwal WHERE id=".$_GET['edit_jadwal']);
            $edit_jdw = mysqli_fetch_assoc($q);
        }
        ?>

        <div id="menu-mahasiswa" class="menu-section" style="display: none;">
            <div class="card">
                <h3><?= isset($edit_mhs) ? 'EDIT MAHASISWA' : 'TAMBAH MAHASISWA' ?></h3>
                <form method="POST" action="dashboard_admin.php?tab=mahasiswa">
                    <input type="hidden" name="id" value="<?= $edit_mhs['id'] ?? '' ?>">
                    <div class="form-grid">
                        <label>Email:</label>
                        <div><input type="email" name="email" required placeholder="nama@unsika.ac.id" value="<?= $edit_mhs['email'] ?? '' ?>"></div>
                        
                        <label>NPM:</label>
                        <div><input type="text" name="npm" required placeholder="2410631001" id="npm_mahasiswa" onkeyup="updatePasswordHint()" value="<?= $edit_mhs['npm'] ?? '' ?>"></div>
                        
                        <label>Nama Lengkap:</label>
                        <div><input type="text" name="nama" required placeholder="Nama Mahasiswa" value="<?= $edit_mhs['nama'] ?? '' ?>"></div>
                        
                        <label>Jurusan:</label>
                        <div>
                            <select name="jurusan">
                                <option <?= (isset($edit_mhs) && $edit_mhs['jurusan'] == 'Informatika') ? 'selected' : '' ?>>Informatika</option>
                                <option <?= (isset($edit_mhs) && $edit_mhs['jurusan'] == 'Sistem Informasi') ? 'selected' : '' ?>>Sistem Informasi</option>
                                <option <?= (isset($edit_mhs) && $edit_mhs['jurusan'] == 'Teknik Komputer') ? 'selected' : '' ?>>Teknik Komputer</option>
                            </select>
                        </div>
                        
                        <label>Password:</label>
                        <div><input type="text" id="password_hint" value="<?= isset($edit_mhs) ? 'Otomatis diubah jika NPM diubah' : '(Otomatis dari NPM)' ?>" readonly style="background:#f5f5f5"></div>
                        
                        <label>Tanggal Lahir:</label>
                        <div><input type="date" name="tgl_lahir" value="<?= $edit_mhs['tgl_lahir'] ?? '' ?>"></div>
                    </div>
                    <?php if(isset($edit_mhs)): ?>
                        <button type="submit" name="update_mahasiswa" class="btn-submit" style="background:#ffc107; color:#333;">Simpan Perubahan</button>
                        <a href="dashboard_admin.php?tab=mahasiswa" class="btn-cancel">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah_mahasiswa" class="btn-submit">Tambah Mahasiswa</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card">
                <h3>DAFTAR MAHASISWA</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>No</th><th>Email</th><th>NPM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th>
                        </thead>
                        <tbody>
                            <?php
                            $no=1;
                            $mhs = mysqli_query($conn, "SELECT * FROM users WHERE role='mahasiswa' ORDER BY npm");
                            while($row = mysqli_fetch_assoc($mhs)) {
                                echo "<tr>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".$row['email']."</td>";
                                echo "<td>".$row['npm']."</td>";
                                echo "<td>".$row['nama']."</td>";
                                echo "<td>".$row['jurusan']."</td>";
                                echo "<td>
                                    <a href='?edit_mahasiswa=".$row['id']."&tab=mahasiswa' class='btn-edit'>Edit</a>
                                    <a href='?hapus_mahasiswa=".$row['id']."&tab=mahasiswa' class='btn-delete' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                                </td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="menu-dosen" class="menu-section" style="display: none;">
            <div class="card">
                <h3><?= isset($edit_dsn) ? 'EDIT DOSEN' : 'TAMBAH DOSEN' ?></h3>
                <form method="POST" action="dashboard_admin.php?tab=dosen">
                    <input type="hidden" name="id" value="<?= $edit_dsn['id'] ?? '' ?>">
                    <div class="form-grid">
                        <label>Email:</label>
                        <div><input type="email" name="email" required placeholder="dosen@unsika.ac.id" value="<?= $edit_dsn['email'] ?? '' ?>"></div>
                        
                        <label>Nama Lengkap:</label>
                        <div><input type="text" name="nama" required placeholder="Nama Dosen" value="<?= $edit_dsn['nama'] ?? '' ?>"></div>
                        
                        <label>Jurusan:</label>
                        <div>
                            <select name="jurusan">
                                <option <?= (isset($edit_dsn) && $edit_dsn['jurusan'] == 'Informatika') ? 'selected' : '' ?>>Informatika</option>
                                <option <?= (isset($edit_dsn) && $edit_dsn['jurusan'] == 'Sistem Informasi') ? 'selected' : '' ?>>Sistem Informasi</option>
                            </select>
                        </div>
                        
                        <label>Password <?= isset($edit_dsn) ? '(Baru)' : '' ?>:</label>
                        <div><input type="text" name="password" <?= isset($edit_dsn) ? '' : 'required' ?> placeholder="<?= isset($edit_dsn) ? 'Kosongkan jika tidak ingin mengubah password' : 'Password login' ?>"></div>
                    </div>
                    <?php if(isset($edit_dsn)): ?>
                        <button type="submit" name="update_dosen" class="btn-submit" style="background:#ffc107; color:#333;">💾 Simpan Perubahan</button>
                        <a href="dashboard_admin.php?tab=dosen" class="btn-cancel">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah_dosen" class="btn-submit">+ Tambah Dosen</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card">
                <h3>DAFTAR DOSEN</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>No</th><th>Email</th><th>Nama</th><th>Jurusan</th><th>Aksi</th>
                        </thead>
                        <tbody>
                            <?php
                            $no=1;
                            $dosen = mysqli_query($conn, "SELECT * FROM users WHERE role='dosen' ORDER BY nama");
                            while($row = mysqli_fetch_assoc($dosen)) {
                                echo "<tr>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".$row['email']."</td>";
                                echo "<td>".$row['nama']."</td>";
                                echo "<td>".$row['jurusan']."</td>";
                                echo "<td>
                                    <a href='?edit_dosen=".$row['id']."&tab=dosen' class='btn-edit'>Edit</a>
                                    <a href='?hapus_dosen=".$row['id']."&tab=dosen' class='btn-delete' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                                </td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="menu-mata_kuliah" class="menu-section" style="display: none;">
            <div class="card">
                <h3><?= isset($edit_mk) ? 'EDIT MATA KULIAH' : 'TAMBAH MATA KULIAH' ?></h3>
                <form method="POST" action="dashboard_admin.php?tab=mata_kuliah">
                    <input type="hidden" name="id" value="<?= $edit_mk['id'] ?? '' ?>">
                    <div class="form-grid">
                        <label>Kode MK:</label>
                        <div><input type="text" name="kode_mk" required placeholder="IF2301" value="<?= $edit_mk['kode_mk'] ?? '' ?>"></div>
                        
                        <label>Nama MK:</label>
                        <div><input type="text" name="nama_mk" required placeholder="Pemrograman Web" value="<?= $edit_mk['nama_mk'] ?? '' ?>"></div>
                        
                        <label>Semester:</label>
                        <div><input type="number" name="semester" required value="<?= $edit_mk['semester'] ?? '' ?>"></div>
                        
                        <label>Dosen Pengajar:</label>
                        <div>
                            <select name="dosen_id">
                                <option value="">Pilih Dosen</option>
                                <?php 
                                $dl=mysqli_query($conn,"SELECT id,nama FROM users WHERE role='dosen'"); 
                                while($d=mysqli_fetch_assoc($dl)){ 
                                    $sel = (isset($edit_mk) && $edit_mk['dosen_id'] == $d['id']) ? 'selected' : '';
                                    echo "<option value='{$d['id']}' $sel>{$d['nama']}</option>"; 
                                } 
                                ?>
                            </select>
                        </div>
                    </div>
                    <?php if(isset($edit_mk)): ?>
                        <button type="submit" name="update_mk" class="btn-submit" style="background:#ffc107; color:#333;">Simpan Perubahan</button>
                        <a href="dashboard_admin.php?tab=mata_kuliah" class="btn-cancel">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah_mk" class="btn-submit">Tambah Mata Kuliah</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card">
                <h3>DAFTAR MATA KULIAH</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th>Semester</th><th>Dosen</th><th>Aksi</th>
                        </thead>
                        <tbody>
                            <?php
                            $no=1;
                            $mk = mysqli_query($conn, "SELECT mk.*, u.nama as dosen_nama FROM mata_kuliah mk LEFT JOIN users u ON mk.dosen_id = u.id ORDER BY mk.kode_mk");
                            while($row = mysqli_fetch_assoc($mk)) {
                                echo "<tr>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".$row['kode_mk']."</td>";
                                echo "<td>".$row['nama_mk']."</td>";
                                echo "<td>".$row['semester']."</td>";
                                echo "<td>".($row['dosen_nama']??'-')."</td>";
                                echo "<td>
                                    <a href='?edit_mk=".$row['id']."&tab=mata_kuliah' class='btn-edit'>Edit</a>
                                    <a href='?hapus_mk=".$row['id']."&tab=mata_kuliah' class='btn-delete' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                                </td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="menu-jadwal" class="menu-section" style="display: none;">
            <div class="card">
                <h3><?= isset($edit_jdw) ? 'EDIT JADWAL' : 'TAMBAH JADWAL' ?></h3>
                <form method="POST" action="dashboard_admin.php?tab=jadwal">
                    <input type="hidden" name="id" value="<?= $edit_jdw['id'] ?? '' ?>">
                    <div class="form-grid">
                        <label>Mata Kuliah:</label>
                        <div>
                            <select name="mk_id" required>
                                <option value="">Pilih MK</option>
                                <?php 
                                $mkl=mysqli_query($conn,"SELECT * FROM mata_kuliah ORDER BY kode_mk"); 
                                while($m=mysqli_fetch_assoc($mkl)){ 
                                    $sel = (isset($edit_jdw) && $edit_jdw['mk_id'] == $m['id']) ? 'selected' : '';
                                    echo "<option value='{$m['id']}' $sel>{$m['kode_mk']} - {$m['nama_mk']}</option>"; 
                                } 
                                ?>
                            </select>
                        </div>
                        
                        <label>Hari:</label>
                        <div>
                            <select name="hari">
                                <?php 
                                $haris = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                                foreach($haris as $h) {
                                    $sel = (isset($edit_jdw) && $edit_jdw['hari'] == $h) ? 'selected' : '';
                                    echo "<option $sel>$h</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <label>Jam Mulai:</label>
                        <div><input type="time" name="jam_mulai" required value="<?= $edit_jdw['jam_mulai'] ?? '' ?>"></div>
                        
                        <label>Jam Selesai:</label>
                        <div><input type="time" name="jam_selesai" required value="<?= $edit_jdw['jam_selesai'] ?? '' ?>"></div>
                        
                        <label>Ruangan:</label>
                        <div><input type="text" name="ruangan" placeholder="Lab Dasar 2" value="<?= $edit_jdw['ruangan'] ?? '' ?>"></div>
                        
                        <label>Jurusan:</label>
                        <div>
                            <select name="jurusan">
                                <option <?= (isset($edit_jdw) && $edit_jdw['jurusan'] == 'Informatika') ? 'selected' : '' ?>>Informatika</option>
                                <option <?= (isset($edit_jdw) && $edit_jdw['jurusan'] == 'Sistem Informasi') ? 'selected' : '' ?>>Sistem Informasi</option>
                            </select>
                        </div>
                    </div>
                    <?php if(isset($edit_jdw)): ?>
                        <button type="submit" name="update_jadwal" class="btn-submit" style="background:#ffc107; color:#333;">Simpan Perubahan</button>
                        <a href="dashboard_admin.php?tab=jadwal" class="btn-cancel">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah_jadwal" class="btn-submit">Tambah Jadwal</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card">
                <h3>DAFTAR JADWAL</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>No</th><th>Hari</th><th>Jam</th><th>Mata Kuliah</th><th>Ruangan</th><th>Jurusan</th><th>Aksi</th>
                        </thead>
                        <tbody>
                            <?php
                            $no=1;
                            $jadwal = mysqli_query($conn, "SELECT j.*, mk.kode_mk, mk.nama_mk FROM jadwal j JOIN mata_kuliah mk ON j.mk_id = mk.id ORDER BY FIELD(j.hari, 'Senin','Selasa','Rabu','Kamis','Jumat'), j.jam_mulai");
                            while($row = mysqli_fetch_assoc($jadwal)) {
                                echo "<tr>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".$row['hari']."</td>";
                                echo "<td>".date('H:i', strtotime($row['jam_mulai']))." - ".date('H:i', strtotime($row['jam_selesai']))."</td>";
                                echo "<td>".$row['kode_mk']." - ".$row['nama_mk']."</td>";
                                echo "<td>".$row['ruangan']."</td>";
                                echo "<td>".$row['jurusan']."</td>";
                                echo "<td>
                                    <a href='?edit_jadwal=".$row['id']."&tab=jadwal' class='btn-edit'>Edit</a>
                                    <a href='?hapus_jadwal=".$row['id']."&tab=jadwal' class='btn-delete' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                                </td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showMenu(menu) {
            // Update URL parameters without reloading so links (like Edit/Delete) stay on correct tab
            const url = new URL(window.location);
            url.searchParams.set('tab', menu);
            window.history.pushState({}, '', url);

            var sections = document.querySelectorAll('.menu-section');
            for (var i = 0; i < sections.length; i++) {
                sections[i].style.display = 'none';
            }
            document.getElementById('menu-' + menu).style.display = 'block';
        }
        
        function updatePasswordHint() {
            var npm = document.getElementById('npm_mahasiswa').value;
            var passwordField = document.getElementById('password_hint');
            if (npm.length >= 4) {
                var last4 = npm.substr(-4);
                passwordField.value = last4 + ' (4 angka terakhir NPM)';
            } else {
                passwordField.value = '(Masukkan NPM minimal 4 digit)';
            }
        }
        
        // Membaca tab yang aktif dari PHP variable yang mengambil dari URL ?tab=...
        var activeTab = "<?= $active_tab ?>";
        showMenu(activeTab);
    </script>
</body>
</html>