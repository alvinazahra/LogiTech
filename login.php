<?php
session_start();
include "koneksi.php";

$error = "";
$email = "";

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: customer.php");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Periksa akun admin
    $stmt = mysqli_prepare($koneksi, "SELECT username, password FROM admin WHERE username = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['role'] = 'admin';
            $_SESSION['admin'] = $admin['username'];
            header("Location: admin/dashboard.php");
            exit;
        }
    }

    // Periksa akun customer (tabel customers)
    $stmt = mysqli_prepare($koneksi, "SELECT id, nama, email, password FROM customers WHERE email = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($customer && password_verify($password, $customer['password'])) {
            session_regenerate_id(true);
            $_SESSION['role'] = 'customer';
            $_SESSION['customer_id'] = (int) $customer['id'];
            $_SESSION['customer'] = $customer['email'];
            $_SESSION['customer_nama'] = $customer['nama'];
            header("Location: customer.php");
            exit;
        }
    }

    $error = "Username/email atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LogiTech</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f4f7fc;
            color: #172033;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: #ffffff;
        }

        nav a.active {
            color: #2878ff;
            font-weight: 600;
        }

        .login-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 8%;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 430px;
            padding: 36px 32px;
            border-radius: 22px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.05);
        }

        .login-card .small-title {
            color: #2878ff;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .login-card h1 {
            font-size: 32px;
            margin: 0 0 8px;
            color: #172033;
        }

        .login-card .subtitle {
            color: #718096;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 18px;
        }

        .form-group label {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            color: #172033;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d8dfeb;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: 0.2s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: #2878ff;
            box-shadow: 0 0 0 3px rgba(40, 120, 255, 0.1);
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 11px;
            background: #2878ff;
            color: #ffffff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #155ed5;
        }

        .login-footer-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #718096;
        }

        .login-footer-link a {
            color: #2878ff;
            text-decoration: none;
            font-weight: bold;
        }

        .login-footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Logi<span>Tech</span></div>

        <nav>
            <a href="index.html">Home</a>
            <a href="index.html#layanan">Layanan</a>
            <a href="index.html#cara-kerja">Cara Kerja</a>
            <a href="tracking.html">Tracking</a>
            <a href="login.php" class="active">Login</a>
        </nav>
    </header>

    <section class="login-section">
        <div class="login-card">
            <p class="small-title">LOGITECH DELIVERY</p>
            <h1>Masuk Akun</h1>
            <p class="subtitle">Silakan masuk menggunakan akun admin atau customer untuk melanjutkan.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email / Username</label>
                    <input type="text" id="email" name="email" placeholder="Masukkan email atau username" value="<?= htmlspecialchars($email) ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="login-button">Login</button>
            </form>

            <p class="login-footer-link">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
            <p class="login-footer-link"><a href="index.html">← Kembali ke Beranda</a></p>
        </div>
    </section>

    <footer>
        <p>© 2026 LogiTech. Pengiriman mudah dari rumah.</p>
    </footer>
</body>
</html>