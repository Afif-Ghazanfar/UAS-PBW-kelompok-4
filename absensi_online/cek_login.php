<?php
include 'includes/koneksi.php';

echo "<h2>🔍 Daftar User dalam Database</h2>";

$query = "SELECT id, email, npm, nama, role, tgl_lahir FROM users";
$result = mysqli_query($conn, $query);

echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background:#ddd'><th>ID</th><th>Email</th><th>NPM</th><th>Nama</th><th>Role</th><th>Tgl Lahir</th></tr>";

if (mysqli_num_rows($result) == 0) {
    echo "<tr><td colspan='6' style='text-align:center'>Tidak Ada Data User! Database kosong.</td></tr>";
} else {
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . ($row['email'] ?? '-') . "</td>";
        echo "<td>" . ($row['npm'] ?? '-') . "</td>";
        echo "<td>" . $row['nama'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "<td>" . ($row['tgl_lahir'] ?? '-') . "</td>";
        echo "</tr>";
    }
}
echo "</table>";

// Tes login mahasiswa
echo "<h3>Tes Login Mahasiswa:</h3>";
$email_mhs = 'budi.santoso@unsika.ac.id';
$pass_mhs = '30092005';
$pass_md5 = md5($pass_mhs);

$cek_mhs = mysqli_query($conn, "SELECT * FROM users WHERE email='$email_mhs' AND password='$pass_md5'");
if(mysqli_num_rows($cek_mhs) > 0) {
    echo "<span style='color:green'>Mahasiswa BISA login! Email: $email_mhs, Password: $pass_mhs</span>";
} else {
    echo "<span style='color:red'>Mahasiswa GAGAL login. Cek data di database.</span>";
}

// Tes login dosen
echo "<h3>Tes Login Dosen:</h3>";
$email_dosen = 'dosen@unsika.ac.id';
$pass_dosen = 'dosen123';
$pass_dosen_md5 = md5($pass_dosen);

$cek_dosen = mysqli_query($conn, "SELECT * FROM users WHERE email='$email_dosen' AND password='$pass_dosen_md5'");
if(mysqli_num_rows($cek_dosen) > 0) {
    echo "<span style='color:green'>Dosen BISA login! Email: $email_dosen, Password: $pass_dosen</span>";
} else {
    echo "<span style='color:red'>Dosen GAGAL login. Cek data di database.</span>";
}
?>