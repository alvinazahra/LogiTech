<?php
session_start();
include "koneksi.php";

// Memastikan customer sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

// Mengambil nama dan ID customer
$nama = htmlspecialchars(
    $_SESSION['customer_nama'] ?? 'Customer',
    ENT_QUOTES,
    'UTF-8'
);

$customer_id = (int) (
    $_SESSION['customer_id']
    ?? $_SESSION['id_customer']
    ?? $_SESSION['id']
    ?? $_SESSION['user_id']
    ?? 0
);

$id_pesanan_baru = (int) ($_GET['id'] ?? 0);

// Mengambil riwayat pesanan milik customer yang sedang login
$riwayat = [];
if ($customer_id > 0) {
    $stmt_riwayat = mysqli_prepare(
        $koneksi,
        "SELECT id, jenis_barang, layanan, harga, status FROM pesanan WHERE customer_id = ? ORDER BY id DESC"
    );
    if ($stmt_riwayat) {
        mysqli_stmt_bind_param($stmt_riwayat, "i", $customer_id);
        mysqli_stmt_execute($stmt_riwayat);
        $res_riwayat = mysqli_stmt_get_result($stmt_riwayat);
        while ($row = mysqli_fetch_assoc($res_riwayat)) {
            $riwayat[] = $row;
        }
        mysqli_stmt_close($stmt_riwayat);
    }
}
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

        nav a:hover {
            color: #2878ff;
        }

        .logout {
            color: #2878ff;
            font-weight: bold;
        }

        /* NOTIFIKASI */

        .notification {
            max-width: 1120px;
            margin: 20px auto 0;
            padding: 15px 20px;
            background: #eaf8ef;
            color: #167c42;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .notification a {
            color: #167c42;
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
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.25s ease,
                        box-shadow 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-primary {
            background: #2878ff;
            color: white;
            border: 1px solid #2878ff;
        }

        .btn-primary:hover {
            background: #155edb;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(40, 120, 255, 0.22);
        }

        .btn-outline {
            background: white;
            color: #2878ff;
            border: 1px solid #2878ff;
        }

        .btn-outline:hover {
            background: #edf4ff;
            transform: translateY(-2px);
        }

        /* CARD HERO */

        .hero-card {
            background: white;
            width: 350px;
            min-width: 300px;
            padding: 35px;
            border-radius: 25px;
            border: 1px solid #e6edf7;
            box-shadow: 0 15px 45px rgba(0,0,0,.07);
            transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hero-card:hover {
            transform: translateY(-6px);
            border-color: #cbdcfb;
            box-shadow: 0 20px 48px rgba(40, 120, 255, 0.12);
        }

        .hero-card .icon {
            font-size: 55px;
            margin-bottom: 20px;
            display: inline-block;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hero-card:hover .icon {
            transform: translateY(-3px);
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

        /* RIWAYAT PESANAN */

        .history-section {
            padding: 0 8% 70px;
        }

        .history-card {
            max-width: 1120px;
            margin: auto;
            background: white;
            border-radius: 22px;
            border: 1px solid #e6edf7;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(23, 32, 51, 0.04);
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .history-header h2 {
            margin: 0;
            font-size: 26px;
        }

        .history-header p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table.history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table.history-table th,
        table.history-table td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid #edf2f7;
        }

        table.history-table th {
            color: #64748b;
            font-weight: bold;
            background: #f8fbff;
        }

        .order-id-badge {
            font-weight: bold;
            color: #2878ff;
        }

        .status-pill {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            background: #eaf2ff;
            color: #2878ff;
            font-size: 12px;
            font-weight: bold;
        }

        .pay-sub {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .track-link {
            color: #2878ff;
            font-weight: bold;
            text-decoration: none;
        }

        .track-link:hover {
            text-decoration: underline;
        }

        /* SECTION LAYANAN */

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
            padding: 32px 30px;
            border-radius: 20px;
            background: #f5f8fc;
            border: 1.5px solid #e4ecf7;
            box-shadow: 0 10px 24px rgba(23, 32, 51, 0.04);
            transform: translateY(0);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .service-card.nonjol {
            transform: translateY(-4px);
            border-color: #cbdcfb;
            background: #f8fbff;
            box-shadow: 0 14px 30px rgba(40, 120, 255, 0.09);
        }

        .service-card:hover {
            transform: translateY(-9px);
            border-color: #2878ff;
            background: #f8fbff;
            box-shadow: 0 20px 38px rgba(40, 120, 255, 0.14);
        }

        .service-card .icon {
            font-size: 40px;
            display: inline-block;
            transform: translateY(0);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .service-card:hover .icon {
            transform: translateY(-3px);
        }

        .service-card h3 {
            font-size: 22px;
            margin: 14px 0 10px;
            color: #172033;
            transition: color 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .service-card:hover h3 {
            color: #2878ff;
        }

        .service-card p {
            color: #64748b;
            line-height: 1.7;
            margin: 0 0 22px;
        }

        /* FOOTER */

        footer {
            padding: 25px;
            text-align: center;
            color: #64748b;
            background: #f5f8fc;
            font-size: 14px;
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

            .history-section {
                padding: 0 5% 50px;
            }

            .history-card {
                padding: 22px;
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
        <a href="#layanan" id="link-layanan-customer">Layanan</a>
        <a href="index.html#cara-kerja">Cara Kerja</a>
        <a href="tracking.php">Tracking</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>

</header>


<!-- NOTIFIKASI PESANAN -->

<?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'berhasil'): ?>

    <div class="notification">
        <div>
            Pesanan berhasil dibuat<?php if ($id_pesanan_baru > 0): ?> dengan nomor pesanan <strong>#<?= $id_pesanan_baru ?></strong><?php endif; ?>! Silakan tunggu konfirmasi dari admin.
        </div>
        <?php if ($id_pesanan_baru > 0): ?>
            <a href="cek_tracking.php?id=<?= $id_pesanan_baru ?>">Lacak Pesanan #<?= $id_pesanan_baru ?> →</a>
        <?php endif; ?>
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

            <a href="tracking.php" class="btn btn-outline">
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


<!-- RIWAYAT PESANAN -->

<section class="history-section" id="riwayat-pesanan">
    <div class="history-card">
        <div class="history-header">
            <div>
                <h2>Riwayat Pesanan Saya</h2>
                <p>Daftar nomor pesanan dan status pengiriman milik akunmu.</p>
            </div>
            <a href="pesan.html" class="btn btn-primary">+ Pesan Pickup Baru</a>
        </div>

        <div class="table-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Jenis Barang</th>
                        <th>Layanan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($riwayat)): ?>
                        <?php foreach ($riwayat as $item): ?>
                            <?php
                                $oid = (int) $item['id'];
                                $statusItem = (string) ($item['status'] ?? 'Menunggu');
                                $payStatus = in_array($statusItem, ['Dikonfirmasi', 'Menunggu Pickup', 'Kurir Menuju Lokasi', 'Paket Dijemput', 'Paket Diproses', 'Dalam Pengiriman', 'Paket Selesai'], true)
                                    ? 'Lunas'
                                    : 'Menunggu Pembayaran';
                            ?>
                            <tr>
                                <td><span class="order-id-badge">#<?= $oid ?></span></td>
                                <td><?= htmlspecialchars((string) ($item['jenis_barang'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($item['layanan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    Rp <?= number_format((float) ($item['harga'] ?? 0), 0, ',', '.') ?>
                                    <span class="pay-sub"><?= htmlspecialchars($payStatus, ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td><span class="status-pill"><?= htmlspecialchars($statusItem, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><a href="cek_tracking.php?id=<?= $oid ?>" class="track-link">Lacak Paket</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #64748b; padding: 24px;">
                                Belum ada riwayat pesanan untuk akun ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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

            <a href="tracking.php" class="btn btn-primary">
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

<script>
    function picuNonjolLayanan() {
        const section = document.getElementById("layanan");
        if (!section) return;

        const cards = section.querySelectorAll(".service-card");
        cards.forEach((card, idx) => {
            card.style.transitionDelay = `${idx * 90}ms`;
            card.classList.add("nonjol");

            setTimeout(() => {
                card.style.transitionDelay = "0ms";
            }, 450 + idx * 90);
        });
    }

    const linkLayanan = document.getElementById("link-layanan-customer");
    if (linkLayanan) {
        linkLayanan.addEventListener("click", () => {
            setTimeout(picuNonjolLayanan, 180);
        });
    }

    const layananSection = document.getElementById("layanan");
    if (layananSection && "IntersectionObserver" in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    picuNonjolLayanan();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        observer.observe(layananSection);
    }
</script>

</body>
</html>