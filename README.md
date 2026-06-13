# Absensi Online Fakultas Ilmu Komputer

## Daftar Anggota Kelompok

| No | Nama | NPM |
|---|---|---|
| 1 | Abdul Aziz Awan | 2410631170051 |
| 2 | Afif Ghazanfar | 2410631170054 |
| 3 | Inong Muliya Zahra | 2410631170145 |

## Deskripsi dan Tujuan Website

Website **Absensi Online Fakultas Ilmu Komputer** adalah aplikasi berbasis web yang dibuat untuk membantu proses absensi mahasiswa secara digital. Sistem ini menyediakan halaman login berdasarkan role pengguna, yaitu **mahasiswa**, **dosen**, dan **admin**.

Tujuan dari website ini adalah mempermudah proses pencatatan kehadiran mahasiswa, membantu dosen dalam melihat data absensi, serta membantu admin dalam mengelola data pengguna, mata kuliah, jadwal, dan rekap absensi.

## Fitur-Fitur Utama Website

### 1. Login Multi-Role
Website memiliki sistem login untuk tiga jenis pengguna:
- **Mahasiswa**
- **Dosen**
- **Admin**

Setelah login, pengguna akan diarahkan ke dashboard sesuai role masing-masing.

### 2. Dashboard Mahasiswa
Mahasiswa dapat melihat jadwal mata kuliah berdasarkan hari dan jurusan. Mahasiswa juga dapat melakukan absensi pada jadwal yang tersedia.

### 3. Proses Absensi
Mahasiswa dapat melakukan absensi melalui tombol yang tersedia pada dashboard. Sistem akan menyimpan:
- ID mahasiswa
- ID jadwal
- Tanggal absensi
- Waktu absensi
- Status absensi
- Lokasi simulasi
- IP address pengguna

Status absensi akan menjadi **hadir**,**sakit** atau **telat** berdasarkan perbandingan waktu absen dengan jam mulai perkuliahan.

### 4. Dashboard Dosen
Dosen dapat melihat data jadwal dan data absensi mahasiswa sesuai kebutuhan sistem.

### 5. Dashboard Admin
Admin dapat mengelola dan melihat data penting seperti:
- Data mahasiswa
- Data dosen
- Data mata kuliah
- Data jadwal
- Data absensi

### 6. Cek Database dan Cek Jadwal
Terdapat halaman tambahan untuk membantu pengecekan data:
- `cek_database.php`
- `cek_jadwal.php`
- `cek_login.php`

File tersebut digunakan untuk memeriksa isi database, jadwal, dan data login yang tersedia.

## Struktur Project

```text
absensi_online/
├── absen.php
├── cek_database.php
├── cek_jadwal.php
├── cek_login.php
├── dashboard.php
├── dashboard_admin.php
├── dashboard_dosen.php
├── index.php
├── logout.php
├── proses_login.php
├── style.css
├── includes/
│   └── koneksi.php
├── public/
│   └── LogoUnsika.png
└── README.md
```

## Penjelasan Folder dan File Penting

| File/Folder | Penjelasan |
|---|---|
| `index.php` | Halaman login utama pengguna. |
| `proses_login.php` | File untuk memproses login berdasarkan email dan password. |
| `dashboard.php` | Dashboard untuk mahasiswa. |
| `dashboard_dosen.php` | Dashboard untuk dosen. |
| `dashboard_admin.php` | Dashboard untuk admin. |
| `absen.php` | File untuk memproses absensi mahasiswa. |
| `logout.php` | File untuk keluar dari sistem dan menghapus session. |
| `cek_database.php` | Halaman untuk mengecek isi database. |
| `cek_jadwal.php` | Halaman untuk mengecek data jadwal. |
| `cek_login.php` | Halaman untuk mengecek data user login. |
| `style.css` | File CSS untuk mengatur tampilan website. |
| `includes/koneksi.php` | File koneksi database MySQL. |
| `public/LogoUnsika.png` | File logo yang digunakan pada tampilan website. |
| `absensi_unsika.sql` | File database yang harus di-import ke phpMyAdmin. |

## Database

Nama database yang digunakan:

```sql
absensi_unsika.sql
```

Tabel utama pada database:
- `users`
- `mata_kuliah`
- `jadwal`
- `absensi`

Konfigurasi koneksi database berada pada file:

```text
includes/koneksi.php
```

Isi konfigurasi koneksi:

```php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'absensi_unsika';
```

## Cara Menjalankan Aplikasi

1. Pastikan sudah menginstall aplikasi server lokal seperti **XAMPP** atau **Laragon**.
2. Jalankan service:
   - Apache
   - MySQL
3. Ekstrak folder project `absensi_online`.
4. Pindahkan folder `absensi_online` ke dalam folder:

   ```text
   C:/xampp/htdocs/
   ```

5. Buka browser, lalu masuk ke:

   ```text
   http://localhost/phpmyadmin
   ```

6. Buat database baru dengan nama:

   ```text
   absensi_unsika
   ```

7. Import file database:

   ```text
   absensi_unsika.sql
   ```

8. Setelah database berhasil di-import, jalankan website melalui browser:

   ```text
   http://localhost/absensi_online/
   ```

## Akun Login

### Akun Mahasiswa

| Email | Password |
|---|---|
| Abdul.Aziz@gmail.com | 0051 |
| Afif.Ghazanfar@gmail.com | 0054 |
| Inong.Zahra@gmail.com | 0145 |

### Akun Dosen

| Email | Password |
|---|---|
| Agung.Susilo@gmail.com | 0030 |
| Dadang.Yusup@gmail.com | 0057 |
| Haodudin.Nurkifli@gmail.com | 0042 |
| Jajam.Haerul@gmail.com | 0070 |
| Susilawati@gmail.com | 0067 |
| Ratna.Mufidah@gmail.com | 0130 |
| Iqbal.Maulana@gmail.com | 0085 |

### Akun Admin

| Email | Password |
|---|---|
| admin@gmail.com | pengelola123 |

## Link Video Presentasi Project

Link video presentasi project:

https://drive.google.com/file/d/1YS_1KESrQ76zABH75CRQYCFuW2p0cMRk/view?usp=sharing

## Catatan

Jika website tidak dapat terhubung ke database, pastikan:
- Nama database sudah sesuai, yaitu `absensi_unsika`.
- File SQL sudah berhasil di-import.
- Apache dan MySQL sudah aktif.
- Folder project berada di dalam `htdocs`.
- Konfigurasi pada `includes/koneksi.php` sudah sesuai dengan server lokal yang digunakan.
