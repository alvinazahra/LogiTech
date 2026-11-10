
<?php
session_start();

// Memastikan customer sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

// Mengambil nama customer
$nama = htmlspecialchars(
    $_SESSION['customer_nama'] ?? 'Customer',
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer - LogiTech</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #f5f8fc;
            color: #172033;
        }

        /* HEADER */

        header {
            background: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            transition: .3s;
        }

        nav a:hover {
            color: #2878ff;
        }

        .logout {
            color: #2878ff;
            font-weight: bold;
        }

        /* HERO */

        .hero {
            min-height: 560px;
            padding: 80px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
        }

        .hero-text {
            max-width: 620px;
        }

        .small-title {
            color: #2878ff;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .hero-text h1 {
            font-size: 60px;
            line-height: 1.1;
            margin: 0;
            color: #172033;
        }

        .hero-text h1 span {
            color: #2878ff;
        }

        .hero-text p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.8;
            margin: 25px 0 30px;
        }

        /* BUTTON */

        .buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 15px 27px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 15px;
            transition: .3s;
        }

        .btn-primary {
            background: #2878ff;
            color: white;
            border: 1px solid #2878ff;
        }

        .btn-primary:hover {
            background: #155edb;
        }

        .btn-outline {
            background: white;
            color: #2878ff;
            border: 1px solid #2878ff;
        }

        .btn-outline:hover {
            background: #edf4ff;
        }

        /* CARD */

        .hero-card {
            background: white;
            width: 350px;
            min-width: 300px;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 15px 45px rgba(0,0,0,.07);
        }

        .hero-card .icon {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .hero-card h2 {
            font-size: 24px;
            margin: 0 0 10px;
        }

        .hero-card p {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .feature {
            padding: 15px 0;
            border-top: 1px solid #e5eaf2;
            font-size: 14px;
        }

        /* SECTION */

        .section {
            padding: 70px 8%;
            background: white;
            text-align: center;
        }

        .section h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .section-desc {
            color: #64748b;
            margin-bottom: 40px;
        }

        .service-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 1000px;
            margin: auto;
            text-align: left;
        }

        .service-card {
            padding: 30px;
            border-radius: 18px;
            background: #f5f8fc;
        }

        .service-card .icon {
            font-size: 40px;
        }

        .service-card h3 {
            font-size: 22px;
        }

        .service-card p {
            color: #64748b;
            line-height: 1.7;
        }

        /* FOOTER */

        footer {
            padding: 25px;
            text-align: center;
            color: #64748b;
            background: #f5f8fc;
            font-size: 14px;
        }

        /* NOTIFIKASI */

        .notification {
            max-width: 1000px;
            margin: 20px auto 0;
            padding: 15px 20px;
            background: #eaf8ef;
            color: #167c42;
            border-radius: 10px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {

            header {
                padding: 20px 5%;
                flex-wrap: wrap;
                gap: 20px;
            }

            nav {
                gap: 15px;
                flex-wrap: wrap;
            }

            .hero {
                flex-direction: column;
                align-items: flex-start;
                padding: 60px 7%;
            }

            .hero-text h1 {
                font-size: 45px;
            }

            .hero-card {
                width: 100%;
            }

            .service-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {

            nav {
                gap: 12px;
            }

            nav a {
                font-size: 13px;
            }

            .hero-text h1 {
                font-size: 38px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }

    </style>
</head>

<body>

<!-- HEADER -->

<header>

    <a href="customer.php" class="logo">
        Logi<span>Tech</span>
    </a>

    <nav>
        <a href="customer.php">Home</a>
        <a href="#layanan">Layanan</a>
        <a href="index.html#cara-kerja">Cara Kerja</a>
        <a href="tracking.html">Tracking</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>

</header>


<!-- NOTIFIKASI PESANAN -->

<?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'berhasil'): ?>

    <div class="notification">
        Pesanan berhasil dibuat! Silakan tunggu konfirmasi dari admin.
    </div>

<?php endif; ?>


<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-text">

        <div class="small-title">
            LOGITECH DELIVERY
        </div>

        <h1>
            Halo, <?= $nama ?>!<br>
            <span>Kirim Paket Tanpa Ribet.</span>
        </h1>

        <p>
            Selamat datang di layanan pelanggan LogiTech.
            Kami datang ke rumahmu untuk mengambil paket.
            Butuh packing? Tenang, kurir LogiTech juga bisa
            membantu mengemas paket langsung di rumah.
        </p>

        <div class="buttons">

            <a href="pesan.html" class="btn btn-primary">
                Pesan Pickup
            </a>

            <a href="tracking.html" class="btn btn-outline">
                Lacak Paket
            </a>

        </div>

    </div>


    <!-- CARD INFORMASI -->

    <div class="hero-card">

        <div class="icon">📦</div>

        <h2>Pickup dari Rumah</h2>

        <p>
            Tidak perlu datang ke agen.
            Cukup pesan, kami yang datang.
        </p>

        <div class="feature">
            🚚 Tanpa minimal paket
        </div>

        <div class="feature">
            📦 Bisa packing di rumah
        </div>

        <div class="feature">
            📍 Tracking paket
        </div>

    </div>

</section>


<!-- LAYANAN -->

<section class="section" id="layanan">

    <h2>Layanan Kami</h2>

    <p class="section-desc">
        Nikmati kemudahan pengiriman paket bersama LogiTech.
    </p>

    <div class="service-cards">

        <div class="service-card">

            <div class="icon">📦</div>

            <h3>Pesan Pickup</h3>

            <p>
                Pesan penjemputan paket langsung dari rumah.
                Kurir kami akan datang sesuai alamat yang kamu berikan.
            </p>

            <a href="pesan.html" class="btn btn-primary">
                Pesan Sekarang
            </a>

        </div>


        <div class="service-card">

            <div class="icon">🔍</div>

            <h3>Lacak Paket</h3>

            <p>
                Pantau perjalanan dan status pengiriman paketmu
                dengan mudah melalui fitur tracking.
            </p>

            <a href="tracking.html" class="btn btn-primary">
                Lacak Sekarang
            </a>

        </div>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <p>
        &copy; 2026 LogiTech Delivery. All Rights Reserved.
    </p>

</footer>

</body>
</html>
