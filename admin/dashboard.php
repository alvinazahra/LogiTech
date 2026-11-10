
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
     WHERE status = 'Menunggu Pickup'"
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
    max-width: 1200px;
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
}

.card h2 {
    color: #2878ff;
    font-size: 32px;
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
    min-width: 850px;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
    font-size: 14px;
}

th {
    color: #718096;
    background: #f8faff;
}

select {
    padding: 9px;
    border: 1px solid #d8dfeb;
    border-radius: 7px;
}

button {
    padding: 9px 13px;
    background: #2878ff;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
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
    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">

    <h1>Dashboard Admin</h1>

    <p class="subtitle">
        Selamat datang, <?= htmlspecialchars($_SESSION['admin']) ?>!
        Kelola semua pesanan pengiriman LogiTech di sini.
    </p>

    <div class="cards">

        <div class="card">
            <p>Total Pesanan</p>
            <h2><?= $total ?></h2>
        </div>

        <div class="card">
            <p>Menunggu Pickup</p>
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
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)): ?>

            <tr>
                <td>#<?= $row['id'] ?></td>

                <td><?= htmlspecialchars($row['nama_pengirim']) ?></td>

                <td><?= htmlspecialchars($row['nomor_telepon']) ?></td>

                <td><?= htmlspecialchars($row['jenis_barang']) ?></td>

                <td><?= $row['berat'] ?> kg</td>

                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>

                <td><?= htmlspecialchars($row['status'] ?? '') ?></td>

                <td>
                    <form action="update_status.php" method="POST">

                        <input type="hidden" name="id"
                        value="<?= $row['id'] ?>">

                        <select name="status">
                            <?php
                            $statuses = [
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
                                <?= ($row['status'] == $s) ? 'selected' : '' ?>>
                                    <?= $s ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Simpan</button>

                    </form>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

</body>
</html>
