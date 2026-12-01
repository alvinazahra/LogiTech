<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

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

if ($id < 1 || !in_array($status, $daftarStatus, true)) {
    die("Data tidak valid.");
}

$stmt = mysqli_prepare($koneksi,
    "UPDATE pesanan SET status = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "si", $status, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: dashboard.php");
    exit;
} else {
    echo "Gagal memperbarui status.";
}
?>