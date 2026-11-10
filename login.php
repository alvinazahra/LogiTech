
<?php
session_start();
include "koneksi.php";

$error = "";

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
    $stmt = mysqli_prepare($koneksi,
        "SELECT * FROM admin WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($hasil);

    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);
        $_SESSION['role'] = 'admin';
        $_SESSION['admin'] = $admin['username'];

        header("Location: admin/dashboard.php");
        exit;

    } else {

        // Periksa akun customer
        $stmt = mysqli_prepare($koneksi,
            "SELECT * FROM customers WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($hasil);

        if ($customer && password_verify($password, $customer['password'])) {

            session_regenerate_id(true);
            $_SESSION['role'] = 'customer';
            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_nama'] = $customer['nama'];

            header("Location: customer.php");
            exit;

        } else {
            $error = "Email/username atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - LogiTech</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f4f7fc;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.container {
    background: white;
    width: 100%;
    max-width: 430px;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0,0,0,.06);
}

.logo {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 25px;
}

.logo span, h2 span {
    color: #2878ff;
}

h2 {
    color: #172033;
}

.desc {
    color: #718096;
    line-height: 1.6;
    margin-bottom: 25px;
}

label {
    display: block;
    font-weight: bold;
    margin: 18px 0 8px;
}

input {
    width: 100%;
    padding: 14px;
    border: 1px solid #d8dfeb;
    border-radius: 9px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 15px;
    background: #2878ff;
    color: white;
    border: none;
    border-radius: 9px;
    margin-top: 25px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.error {
    color: #c62828;
    background: #fff0f0;
    padding: 12px;
    border-radius: 8px;
}

.success {
    color: #167c42;
    background: #eaf8ef;
    padding: 12px;
    border-radius: 8px;
}

.bottom {
    text-align: center;
    margin-top: 22px;
    color: #718096;
}

a {
    color: #2878ff;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">Logi<span>Tech</span></div>

    <h2>Selamat <span>Datang!</span></h2>

    <p class="desc">
        Login sebagai customer atau admin
        untuk melanjutkan.
    </p>

    <?php if (isset($_GET['daftar'])): ?>
        <p class="success">Pendaftaran berhasil! Silakan login.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Email / Username Admin</label>
        <input type="text" name="email"
        placeholder="Masukkan email atau username" required>

        <label>Password</label>
        <input type="password" name="password"
        placeholder="Masukkan password" required>

        <button type="submit">Login</button>

    </form>

    <div class="bottom">
        Belum punya akun customer?
        <a href="register.php">Daftar</a>
    </div>

    <div class="bottom">
        <a href="index.html">← Kembali ke Home</a>
    </div>

</div>

</body>
</html>