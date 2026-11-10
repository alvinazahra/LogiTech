
<?php
include "koneksi.php";

mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = "Semua data wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sama.";
    } else {
        $stmt = mysqli_prepare($koneksi,
            "SELECT id FROM customers WHERE email = ?"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($hasil) > 0) {
            $error = "Email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO customers (nama, email, password)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "sss",
                $nama, $email, $hash
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?daftar=berhasil");
                exit;
            } else {
                $error = "Pendaftaran gagal.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Customer - LogiTech</title>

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
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.container {
    background: white;
    width: 100%;
    max-width: 450px;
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
    margin-bottom: 10px;
}

.desc {
    color: #718096;
    line-height: 1.6;
    margin-bottom: 25px;
}

label {
    display: block;
    font-weight: bold;
    margin: 17px 0 8px;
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

    <h2>Buat Akun <span>Customer</span></h2>

    <p class="desc">
        Daftar sekarang dan nikmati kemudahan
        pengiriman paket dari rumah.
    </p>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Lengkap</label>
        <input type="text" name="nama"
        placeholder="Masukkan nama lengkap" required>

        <label>Email</label>
        <input type="email" name="email"
        placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password"
        placeholder="Minimal 8 karakter" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi"
        placeholder="Ulangi password" required>

        <button type="submit">Daftar Sekarang</button>

    </form>

    <div class="bottom">
        Sudah punya akun?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>