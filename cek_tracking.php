<?php
session_start();
include "koneksi.php";

// Pastikan customer sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

$customer_id = (int) (
    $_SESSION['customer_id']
    ?? $_SESSION['id_customer']
    ?? $_SESSION['id']
    ?? $_SESSION['user_id']
    ?? 0
);

function aman($value) {
    return htmlspecialchars((string)($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function tampilkanPesanError($judul, $pesan) {
    $judulAman = aman($judul);
    $pesanAman = aman($pesan);
    echo <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{$judulAman} - LogiTech</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
body { background: #f4f7fc; color: #172033; min-height: 100vh; display: flex; flex-direction: column; }
header { background: white; padding: 20px 8%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
.logo { font-size: 27px; font-weight: bold; color: #172033; }
.logo span { color: #2878ff; }
header a { text-decoration: none; color: #2878ff; font-weight: 600; }
.wrap { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
.box { max-width: 500px; width: 100%; background: white; padding: 34px; border-radius: 18px; box-shadow: 0 8px 35px rgba(30,60,100,0.07); text-align: center; }
.box h1 { font-size: 24px; margin-bottom: 12px; color: #172033; }
.box p { color: #64748b; line-height: 1.6; margin-bottom: 24px; font-size: 14px; }
.btn { display: inline-block; padding: 12px 22px; border-radius: 9px; background: #2878ff; color: white; text-decoration: none; font-weight: bold; font-size: 14px; }
.btn:hover { background: #155ed5; }
</style>
</head>
<body>
<header>
    <div class="logo">Logi<span>Tech</span></div>
    <a href="customer.php">Dashboard</a>
</header>
<div class="wrap">
    <div class="box">
        <h1>{$judulAman}</h1>
        <p>{$pesanAman}</p>
        <a href="tracking.php" class="btn">Kembali ke Tracking</a>
    </div>
</div>
</body>
</html>
HTML;
    exit;
}

if ($customer_id <= 0) {
    tampilkanPesanError(
        "Sesi Tidak Valid",
        "ID akun customer belum tersimpan di session. Pastikan login.php mengisi \$_SESSION['customer_id']."
    );
}

if ($id <= 0) {
    tampilkanPesanError("Nomor Pesanan Tidak Valid", "Masukkan nomor pesanan yang valid untuk melacak paket Anda.");
}

$query = "SELECT * FROM pesanan WHERE id = ? AND customer_id = ?";
$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    tampilkanPesanError("Kesalahan Sistem", "Gagal menyiapkan query pelacakan pesanan.");
}

mysqli_stmt_bind_param($stmt, "ii", $id, $customer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    tampilkanPesanError(
        "Pesanan Tidak Ditemukan",
        "Nomor pesanan #{$id} tidak ditemukan atau bukan milik akun Anda."
    );
}

$statusList = [
    'Menunggu Pickup',
    'Kurir Menuju Lokasi',
    'Paket Dijemput',
    'Paket Diproses',
    'Dalam Pengiriman',
    'Paket Selesai'
];

$status = $data['status'] ?: 'Menunggu Pickup';
$statusPembayaran = !empty($data['status_pembayaran'])
    ? $data['status_pembayaran']
    : (in_array($status, ['Dikonfirmasi', 'Menunggu Pickup', 'Kurir Menuju Lokasi', 'Paket Dijemput', 'Paket Diproses', 'Dalam Pengiriman', 'Paket Selesai'], true) ? 'Lunas' : 'Menunggu Pembayaran');

$catatanMentah = (string) ($data['catatan'] ?? '');
$metodePembayaran = !empty($data['metode_pembayaran']) ? $data['metode_pembayaran'] : 'COD';
if (preg_match('/\[Metode:\s*([^\]]+)\]/i', $catatanMentah, $mMetode)) {
    $metodePembayaran = trim($mMetode[1]);
}

$buktiPembayaran = $data['bukti_pembayaran'] ?? '';
if (empty($buktiPembayaran) && preg_match('/\[Bukti:\s*([^\]]+)\]/i', $catatanMentah, $mBukti)) {
    $buktiPembayaran = trim($mBukti[1]);
}

$catatanTampil = trim((string) preg_replace('/\s*\[(Metode|Bukti):[^\]]*\]/i', '', $catatanMentah));

$posisi = array_search($status, $statusList);

if ($posisi === false) {
    $posisi = 0;
}

$ikon = ['📝', '🚚', '📦', '🏢', '🚛', '🏠'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Pengiriman - LogiTech</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f7fc;
    color: #172033;
}

/* HEADER */

header {
    background: white;
    padding: 20px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #172033;
}

.logo span {
    color: #2878ff;
}

header a {
    text-decoration: none;
    color: #2878ff;
    font-weight: 600;
}

/* CONTAINER */

.container {
    max-width: 950px;
    margin: 45px auto;
    padding: 0 20px;
}

/* TITLE */

.page-title {
    margin-bottom: 25px;
}

.page-title p {
    color: #2878ff;
    font-size: 13px;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 9px;
}

.page-title h1 {
    font-size: 30px;
}

.page-title span {
    color: #2878ff;
}

/* CARD */

.tracking-card {
    background: white;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 8px 35px rgba(30,60,100,0.07);
    margin-bottom: 25px;
}

/* ORDER HEADER */

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    padding-bottom: 23px;
    border-bottom: 1px solid #edf0f5;
}

.order-header h2 {
    font-size: 21px;
}

.order-number {
    color: #2878ff;
    font-weight: bold;
    font-size: 20px;
}

.order-date {
    color: #8993a5;
    font-size: 13px;
    margin-top: 8px;
}

/* STATUS */

.status-heading {
    margin: 25px 0 20px;
}

.status-heading h3 {
    font-size: 19px;
    margin-bottom: 7px;
}

.status-heading p {
    color: #7b8799;
    font-size: 14px;
}

.status-badge {
    display: inline-block;
    background: #eaf2ff;
    color: #2878ff;
    padding: 9px 17px;
    border-radius: 30px;
    font-weight: bold;
    font-size: 13px;
    margin-top: 12px;
}

/* TIMELINE */

.timeline {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    margin: 35px 0;
    position: relative;
    gap: 5px;
}

.timeline::before {
    content: "";
    position: absolute;
    height: 4px;
    background: #e5eaf2;
    top: 17px;
    left: 8%;
    right: 8%;
}

.progress {
    position: absolute;
    height: 4px;
    background: #2878ff;
    top: 17px;
    left: 8%;
    width: <?= $posisi / 5 * 84 ?>%;
    transition: 0.3s;
}

.step {
    position: relative;
    z-index: 1;
    text-align: center;
}

.step-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #edf1f7;
    color: #9aa5b5;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 12px;
    font-size: 17px;
    border: 3px solid white;
}

.step.active .step-icon {
    background: #2878ff;
    color: white;
    box-shadow: 0 0 0 3px #e2edff;
}

.step p {
    font-size: 11px;
    color: #8993a5;
    line-height: 1.5;
}

.step.active p {
    color: #2878ff;
    font-weight: bold;
}

/* DETAIL */

.detail-title {
    font-size: 19px;
    margin-bottom: 20px;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.detail-box {
    background: #f7f9fd;
    border-radius: 12px;
    padding: 20px;
    min-width: 0;
}

.detail-box h3 {
    color: #2878ff;
    font-size: 15px;
    margin-bottom: 17px;
}

.detail-item {
    margin-bottom: 15px;
}

.detail-item:last-child {
    margin-bottom: 0;
}

.detail-item small {
    display: block;
    color: #8792a5;
    margin-bottom: 5px;
    font-size: 12px;
}

.detail-item p {
    font-size: 14px;
    font-weight: 600;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* PRICE */

.price-box {
    margin-top: 20px;
    background: #edf4ff;
    padding: 18px 20px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.price-box p {
    color: #52627a;
    font-size: 14px;
}

.price-box h3 {
    color: #2878ff;
    font-size: 22px;
}

/* BUTTON */

.button-area {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.btn {
    padding: 13px 22px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.btn-primary {
    background: #2878ff;
    color: white;
}

.btn-primary:hover {
    background: #155ed5;
}

.btn-outline {
    border: 1px solid #2878ff;
    color: #2878ff;
    background: white;
}

.btn-outline:hover {
    background: #edf4ff;
}

/* FOOTER */

footer {
    text-align: center;
    padding: 25px;
    color: #929bad;
    font-size: 13px;
}

/* RESPONSIVE */

@media (max-width: 650px) {

    header {
        padding: 18px 5%;
    }

    .container {
        margin: 30px auto;
    }

    .tracking-card {
        padding: 20px;
    }

    .detail-grid {
        grid-template-columns: 1fr;
    }

    .timeline {
        grid-template-columns: repeat(3, 1fr);
        row-gap: 25px;
    }

    .timeline::before,
    .progress {
        display: none;
    }

    .page-title h1 {
        font-size: 25px;
    }

    .step p {
        font-size: 10px;
    }

    .price-box h3 {
        font-size: 18px;
    }
}

</style>
</head>

<body>

<header>
    <div class="logo">Logi<span>Tech</span></div>
    <a href="tracking.php">Kembali ke Tracking</a>
</header>

<div class="container">

    <div class="page-title">
        <p>LOGITECH DELIVERY</p>
        <h1>Detail <span>Pengiriman</span></h1>
    </div>

    <div class="tracking-card">

        <div class="order-header">
            <div>
                <h2>Informasi Pesanan</h2>
                <p class="order-date">
                    Pesanan dibuat:
                    <?= aman($data['created_at'] ?? '-') ?>
                </p>
            </div>

            <div class="order-number">
                #<?= aman($data['id']) ?>
            </div>
        </div>

        <div class="status-heading">
            <h3>Status Pengiriman</h3>
            <p>Berikut perkembangan perjalanan paketmu.</p>

            <div class="status-badge">
                <?= aman($status) ?>
            </div>
        </div>

        <div class="timeline">

            <div class="progress"></div>

            <?php foreach ($statusList as $i => $namaStatus): ?>

                <div class="step <?= $i <= $posisi ? 'active' : '' ?>">

                    <div class="step-icon">
                        <?= $ikon[$i] ?>
                    </div>

                    <p><?= aman($namaStatus) ?></p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <div class="tracking-card">

        <h2 class="detail-title">Informasi Pengiriman</h2>

        <div class="detail-grid">

            <div class="detail-box">

                <h3>👤 Data Pengirim</h3>

                <div class="detail-item">
                    <small>Nama Pengirim</small>
                    <p><?= aman($data['nama_pengirim']) ?></p>
                </div>

                <div class="detail-item">
                    <small>Nomor Telepon</small>
                    <p><?= aman($data['nomor_telepon']) ?></p>
                </div>

                <div class="detail-item">
                    <small>Alamat Pickup</small>
                    <p><?= aman($data['alamat_pickup']) ?></p>
                </div>

            </div>

            <div class="detail-box">

                <h3>📍 Data Penerima</h3>

                <div class="detail-item">
                    <small>Alamat Tujuan</small>
                    <p><?= aman($data['alamat_tujuan']) ?></p>
                </div>

                <div class="detail-item">
                    <small>Jenis Barang</small>
                    <p><?= aman($data['jenis_barang']) ?></p>
                </div>

                <div class="detail-item">
                    <small>Berat Paket</small>
                    <p><?= aman($data['berat']) ?> kg</p>
                </div>

            </div>

        </div>

        <div class="detail-box" style="margin-top:18px;">

            <h3>📦 Detail Layanan</h3>

            <div class="detail-grid">

                <div class="detail-item">
                    <small>Jenis Layanan</small>
                    <p><?= aman($data['layanan']) ?></p>
                </div>

                <div class="detail-item">
                    <small>Metode Pembayaran</small>
                    <p><?= aman($metodePembayaran) ?></p>
                </div>

                <div class="detail-item">
                    <small>Status Pembayaran</small>
                    <p><?= aman($statusPembayaran) ?></p>
                </div>

                <div class="detail-item">
                    <small>Bukti Pembayaran</small>
                    <?php if (!empty($buktiPembayaran)): ?>
                        <p><a href="<?= aman($buktiPembayaran) ?>" target="_blank" style="color:#2878ff;text-decoration:none;">Lihat Bukti Pembayaran</a></p>
                    <?php else: ?>
                        <p>Belum diupload</p>
                    <?php endif; ?>
                </div>

                <div class="detail-item">
                    <small>Catatan Pesanan</small>
                    <p><?= aman($catatanTampil !== '' ? $catatanTampil : 'Tidak ada catatan') ?></p>
                </div>

            </div>

        </div>

        <div class="price-box">
            <p>Total Biaya Pengiriman</p>
            <h3>Rp <?= number_format((float)$data['harga'], 0, ',', '.') ?></h3>
        </div>

        <div class="button-area">

            <a href="tracking.php" class="btn btn-primary">
                Kembali ke Tracking
            </a>

            <a href="customer.php" class="btn btn-outline">
                Dashboard Customer
            </a>

        </div>

    </div>

</div>

<footer>
    © 2026 LogiTech. Pengiriman mudah dari rumah.
</footer>

</body>
</html>