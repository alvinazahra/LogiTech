<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$status_pembayaran = $_POST['status_pembayaran'] ?? '';

$daftarStatus = [
    'Menunggu',
    'Dikonfirmasi',
    'Menunggu Pickup',
    'Kurir Menuju Lokasi',
    'Paket Dijemput',
    'Paket Diproses',
    'Dalam Pengiriman',
    'Paket Selesai'
];

$daftarPembayaran = [
    'Menunggu Pembayaran',
    'Pembayaran Dikonfirmasi',
    'Lunas'
];

if ($id < 1 || !in_array($status, $daftarStatus, true)) {
    die("Data tidak valid.");
}

if ($status_pembayaran === '') {
    if ($status === 'Dikonfirmasi' || $status === 'Paket Selesai') {
        $status_pembayaran = 'Lunas';
    } else {
        $status_pembayaran = 'Menunggu Pembayaran';
    }
}

if (!in_array($status_pembayaran, $daftarPembayaran, true)) {
    die("Status pembayaran tidak valid.");
}

$stmt = mysqli_prepare($koneksi,
    "UPDATE pesanan SET status = ?, status_pembayaran = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "ssi", $status, $status_pembayaran, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: dashboard.php");
    exit;
} else {
    echo "Gagal memperbarui status.";
}
?>