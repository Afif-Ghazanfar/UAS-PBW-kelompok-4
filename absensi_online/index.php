<?php
session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'mahasiswa') {
        header("Location: dashboard.php");
        exit();
    } elseif ($_SESSION['role'] == 'dosen') {
        header("Location: dashboard_dosen.php");
        exit();
    } elseif ($_SESSION['role'] == 'admin') {
        header("Location: dashboard_admin.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Absensi Online Fakultas Ilmu Komputer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
            display: flex;
        }

        /* Left Side - Branding */
        .brand-side {
            flex: 1;
            background: linear-gradient(135deg, #800000 0%, #a52a2a 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .brand-side::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255, 215, 0, 0.05);
            transform: rotate(45deg);
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .brand-side .logo {
            margin-bottom: 40px;
        }

        .brand-side .logo img {
            width: 80px;
            height: auto;
            background: white;
            border-radius: 50%;
            padding: 8px;
            margin-bottom: 20px;
        }

        .brand-side h1 {
            font-size: 36px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .brand-side p {
            font-size: 18px;
            line-height: 1.6;
            opacity: 0.9;
            max-width: 400px;
        }

        .features {
            margin-top: 50px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 215, 0, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .feature-text {
            font-size: 14px;
        }

        /* Right Side - Login Form */
        .login-side {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 40px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header h2 {
            color: #800000;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #888;
            font-size: 14px;
        }

        .alert {
            background: #fff3e0;
            color: #800000;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #FFD700;
            font-size: 14px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .input-group input:focus {
            outline: none;
            border-color: #FFD700;
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #800000;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #a52a2a;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(128, 0, 0, 0.2);
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #aaa;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .brand-side {
                padding: 40px 30px;
                text-align: center;
            }
            .brand-side p {
                margin: 0 auto;
            }
            .features {
                align-items: center;
            }
            .login-side {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Left Side - Branding -->
    <div class="brand-side">
        <div class="brand-content">
            <div class="logo">
                <img src="public/LogoUnsika.png" alt="Logo UNSIKA" style="width: 100px; height: auto; border-radius: 50%; margin-bottom: 15px;">
            </div>
            <h1>Fakultas Ilmu Komputer</h1>
            <p>Sistem Absensi Online terintegrasi untuk mendukung proses pembelajaran yang lebih efisien dan transparan.</p>
            
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon"></div>
                    <div class="feature-text">Absensi real-time dari smartphone</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"></div>
                    <div class="feature-text">Rekap kehadiran otomatis</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"></div>
                    <div class="feature-text">Aman dan terintegrasi dengan sistem akademik</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="login-side">
        <div class="login-container">
            <div class="login-header">
                <h2>Selamat Datang</h2>
                <p>Silakan login dengan email kampus Anda</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert">
                    Email atau Password salah. Silakan coba lagi.
                </div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST">
                <div class="input-group">
                    <label>Email Kampus</label>
                    <input type="email" name="username" placeholder="contoh: nama@unsika.ac.id" required autofocus>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password Anda" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="footer">
                &copy; 2024 Fakultas Ilmu Komputer - UNSIKA
            </div>
        </div>
    </div>
</body>
</html>