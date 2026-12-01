<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$total = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah FROM pesanan"
))['jumlah'];

$menunggu = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah FROM pesanan
     WHERE status IN ('Menunggu', 'Menunggu Pickup')"
))['jumlah'];

$selesai = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) AS jumlah FROM pesanan
     WHERE status = 'Paket Selesai'"
))['jumlah'];

$data = mysqli_query($koneksi,
    "SELECT * FROM pesanan ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - LogiTech</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f4f7fc;
    color: #172033;
}

header {
    background: white;
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,.04);
}

.logo {
    font-size: 28px;
    font-weight: bold;
}

.logo span {
    color: #2878ff;
}

.logout {
    color: #2878ff;
    text-decoration: none;
    font-weight: bold;
}

.container {
    max-width: 1250px;
    margin: 40px auto;
    padding: 0 20px;
}

.subtitle {
    color: #718096;
    margin-bottom: 30px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(0,0,0,.04);
}

.card p {
    color: #718096;
    margin: 0 0 8px 0;
}

.card h2 {
    color: #2878ff;
    font-size: 32px;
    margin: 0;
}

.table-box {
    background: white;
    padding: 25px;
    border-radius: 16px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1020px;
}

th, td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
    font-size: 14px;
    vertical-align: middle;
}

th {
    color: #718096;
    background: #f8faff;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: bold;
    background: #eef4ff;
    color: #2878ff;
}

.pay-info {
    font-size: 12px;
    color: #4a5568;
    margin-top: 4px;
}

.pay-link {
    display: inline-block;
    font-size: 12px;
    color: #2878ff;
    font-weight: bold;
    text-decoration: none;
    margin-top: 4px;
}

.pay-link:hover {
    text-decoration: underline;
}

.aksi-group {
    display: flex;
    gap: 6px;
    align-items: center;
    flex-wrap: wrap;
}

select {
    padding: 8px;
    border: 1px solid #d8dfeb;
    border-radius: 7px;
    background: white;
}

button {
    padding: 8px 12px;
    background: #2878ff;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    font-size: 13px;
}

.btn-konfirmasi {
    background: #16a34a;
}

@media(max-width: 700px) {
    .cards {
        grid-template-columns: 1fr;
    }

    header {
        padding: 20px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">Logi<span>Tech</span></div>
    <a href="../logout.php" class="logout">Logout</a>
</header>

<div class="container">

    <h1>Dashboard Admin</h1>

    <p class="subtitle">
        Selamat datang, <?= htmlspecialchars($_SESSION['admin'] ?? 'Admin') ?>!
        Konfirmasi pesanan customer, pantau pembayaran, dan kelola pengiriman di sini.
    </p>

    <div class="cards">

        <div class="card">
            <p>Total Pesanan</p>
            <h2><?= $total ?></h2>
        </div>

        <div class="card">
            <p>Menunggu Konfirmasi / Pickup</p>
            <h2><?= $menunggu ?></h2>
        </div>

        <div class="card">
            <p>Pesanan Selesai</p>
            <h2><?= $selesai ?></h2>
        </div>

    </div>

    <div class="table-box">

        <h2>Data Pesanan Pelanggan</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Pengirim</th>
                <th>Nomor Telepon</th>
                <th>Jenis Barang</th>
                <th>Berat</th>
                <th>Harga</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)): ?>
            <?php
                $statusSekarang = $row['status'] ?? 'Menunggu';
                $layanan = strtoupper($row['layanan'] ?? '-');
                $metodeBayar = !empty($row['metode_pembayaran']) ? $row['metode_pembayaran'] : 'COD';
                $buktiBayar = $row['bukti_pembayaran'] ?? '';
                $nominalBayar = 'Rp ' . number_format((int) ($row['harga'] ?? 0), 0, ',', '.');
                $statusBayar = (!empty($row['status_pembayaran']))
                    ? $row['status_pembayaran']
                    : (in_array($statusSekarang, ['Dikonfirmasi', 'Kurir Menuju Lokasi', 'Paket Dijemput', 'Paket Diproses', 'Dalam Pengiriman', 'Paket Selesai']) ? 'Lunas' : 'Menunggu Pembayaran');
            ?>

            <tr>
                <td>#<?= $row['id'] ?></td>

                <td><?= htmlspecialchars($row['nama_pengirim']) ?></td>

                <td><?= htmlspecialchars($row['nomor_telepon']) ?></td>

                <td><?= htmlspecialchars($row['jenis_barang']) ?></td>

                <td><?= $row['berat'] ?> kg</td>

                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>

                <td>
                    <span class="badge"><?= htmlspecialchars($layanan) ?></span>
                    <div class="pay-info"><?= htmlspecialchars($metodeBayar) ?> &bull; <?= htmlspecialchars($statusBayar) ?> (<?= $nominalBayar ?>)</div>
                    <?php if (!empty($buktiBayar)): ?>
                        <a href="../<?= htmlspecialchars($buktiBayar) ?>" target="_blank" class="pay-link">Lihat Bukti</a>
                    <?php else: ?>
                        <div class="pay-info">Belum ada bukti</div>
                    <?php endif; ?>
                </td>

                <td><strong><?= htmlspecialchars($statusSekarang) ?></strong></td>

                <td>
                    <div class="aksi-group">
                        <?php if ($statusSekarang === 'Menunggu' || $statusSekarang === 'Menunggu Pickup'): ?>
                        <form action="update_status.php" method="POST" style="margin:0;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="status" value="Dikonfirmasi">
                            <input type="hidden" name="status_pembayaran" value="Lunas">
                            <button type="submit" class="btn-konfirmasi">Konfirmasi</button>
                        </form>
                        <?php endif; ?>

                        <form action="update_status.php" method="POST" class="aksi-group" style="margin:0;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">

                            <select name="status">
                                <?php
                                $statuses = [
                                    'Menunggu',
                                    'Dikonfirmasi',
                                    'Menunggu Pickup',
                                    'Kurir Menuju Lokasi',
                                    'Paket Dijemput',
                                    'Paket Diproses',
                                    'Dalam Pengiriman',
                                    'Paket Selesai'
                                ];

                                foreach ($statuses as $s):
                                ?>
                                    <option value="<?= $s ?>"
                                    <?= ($statusSekarang == $s) ? 'selected' : '' ?>>
                                        <?= $s ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select name="status_pembayaran">
                                <?php
                                $payStatuses = [
                                    'Menunggu Pembayaran',
                                    'Pembayaran Dikonfirmasi',
                                    'Lunas'
                                ];

                                foreach ($payStatuses as $ps):
                                ?>
                                    <option value="<?= $ps ?>"
                                    <?= ($statusBayar == $ps) ? 'selected' : '' ?>>
                                        <?= $ps ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit">Simpan</button>
                        </form>
                    </div>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

</body>
</html>