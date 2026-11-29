<?php
session_start();
$isCustomerLoggedIn = isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tracking Paket - LogiTech</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f7fc;
    color: #172033;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

header {
    background: #ffffff;
    padding: 22px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e6edf7;
}

.logo {
    font-size: 28px;
    font-weight: bold;
    color: #172033;
    text-decoration: none;
}

.logo span {
    color: #2878ff;
}

nav {
    display: flex;
    align-items: center;
    gap: 30px;
}

nav a {
    color: #172033;
    text-decoration: none;
    font-size: 15px;
    transition: color 0.25s ease;
}

nav a:hover,
nav a.active {
    color: #2878ff;
    font-weight: 600;
}

nav a.logout {
    color: #2878ff;
    font-weight: bold;
}

.main-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 45px 20px;
}

.tracking-box {
    background: #ffffff;
    width: 100%;
    max-width: 680px;
    padding: 44px 36px;
    border-radius: 22px;
    box-shadow: 0 12px 35px rgba(30, 60, 100, 0.06);
    text-align: center;
}

.badge {
    display: inline-block;
    background: #eaf2ff;
    color: #2878ff;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 0.8px;
    padding: 7px 14px;
    border-radius: 999px;
    margin-bottom: 14px;
}

.tracking-box h1 {
    font-size: 38px;
    margin-bottom: 10px;
}

.tracking-box h1 span {
    color: #2878ff;
}

.tracking-box .subtitle {
    color: #64748b;
    font-size: 15px;
    margin-bottom: 28px;
}

.form-card {
    background: #f8fbff;
    border: 1px solid #e4ecf7;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    gap: 12px;
    align-items: center;
}

.form-card input {
    flex: 1;
    padding: 14px 16px;
    border: 1px solid #d8dfeb;
    border-radius: 10px;
    font-size: 15px;
    outline: none;
    background: #ffffff;
}

.form-card input:focus {
    border-color: #2878ff;
    box-shadow: 0 0 0 3px rgba(40, 120, 255, 0.12);
}

.form-card button {
    padding: 14px 24px;
    border: none;
    border-radius: 10px;
    background: #2878ff;
    color: #ffffff;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.25s ease;
    white-space: nowrap;
}

.form-card button:hover {
    background: #155ed5;
}

.helper {
    margin-top: 14px;
    font-size: 13px;
    color: #8993a5;
}

footer {
    text-align: center;
    padding: 24px;
    color: #64748b;
    font-size: 14px;
}

@media (max-width: 600px) {
    .form-card {
        flex-direction: column;
    }

    .form-card button {
        width: 100%;
    }
}
</style>
</head>
<body>

<header>
    <a href="<?= $isCustomerLoggedIn ? 'customer.php' : 'index.html' ?>" class="logo">
        Logi<span>Tech</span>
    </a>

    <nav>
        <a href="<?= $isCustomerLoggedIn ? 'customer.php' : 'index.html' ?>">Home</a>
        <a href="<?= $isCustomerLoggedIn ? 'customer.php#layanan' : 'index.html#layanan' ?>">Layanan</a>
        <a href="index.html#cara-kerja">Cara Kerja</a>
        <a href="tracking.php" class="active">Tracking</a>
        <?php if ($isCustomerLoggedIn): ?>
            <a href="logout.php" class="logout">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main class="main-wrap">
    <div class="tracking-box">
        <div class="badge">CEK STATUS PENGIRIMAN</div>
        <h1>Lacak <span>Paketmu.</span></h1>
        <p class="subtitle">Masukkan nomor pesanan untuk mengetahui status pengiriman.</p>

        <form action="cek_tracking.php" method="GET" class="form-card">
            <input type="number" name="id" min="1" placeholder="Contoh: 2" required>
            <button type="submit">Lacak Paket</button>
        </form>

        <p class="helper">Masukkan angka ID pesanan, lalu klik Lacak Paket.</p>
    </div>
</main>

<footer>
    © 2026 LogiTech. Pengiriman mudah dari rumah.
</footer>

</body>
</html>