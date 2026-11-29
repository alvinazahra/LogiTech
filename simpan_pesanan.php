<?php
session_start();
include "koneksi.php";

// Pastikan customer sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

// Pastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pesan.html");
    exit;
}

// Identitas customer yang sedang login
$customer_id = $_SESSION['customer_id'] ?? null;
$customer_nama = trim($_SESSION['customer_nama'] ?? '');

if (empty($customer_id) && $customer_nama === '') {
    die("Sesi customer tidak lengkap. Silakan login ulang. <br><a href='login.php'>Login</a>");
}

// Mengambil data dari formulir
$nama_pengirim = trim($_POST['nama_pengirim'] ?? '');
$nomor_telepon = trim($_POST['nomor_telepon'] ?? '');
$alamat_pickup = trim($_POST['alamat_pickup'] ?? '');
$alamat_tujuan = trim($_POST['alamat_tujuan'] ?? '');
$jenis_barang = trim($_POST['jenis_barang'] ?? '');
$berat = $_POST['berat'] ?? '';
$layanan = $_POST['layanan'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');
$harga = $_POST['harga'] ?? '';

// Validasi data wajib
if (
    $nama_pengirim === '' ||
    $nomor_telepon === '' ||
    $alamat_pickup === '' ||
    $alamat_tujuan === '' ||
    $jenis_barang === '' ||
    $berat === '' ||
    $layanan === '' ||
    $harga === ''
) {
    die("Data pesanan belum lengkap. 
    <br><a href='pesan.html'>Kembali ke formulir</a>");
}

// Validasi tambahan
if (!is_numeric($berat) || $berat <= 0) {
    die("Berat paket tidak valid.");
}

if (!is_numeric($harga) || $harga < 0) {
    die("Harga pesanan tidak valid.");
}

if (!in_array($layanan, ['pickup', 'packing'])) {
    die("Jenis layanan tidak valid.");
}

$berat_val = (float) $berat;
$harga_val = (int) $harga;
$customer_id_val = (int) $customer_id;

// Menyimpan pesanan ke database beserta customer_id pemiliknya
$stmt = mysqli_prepare($koneksi, "
    INSERT INTO pesanan (
        customer_id,
        nama_pengirim,
        nomor_telepon,
        alamat_pickup,
        alamat_tujuan,
        jenis_barang,
        berat,
        layanan,
        catatan,
        harga,
        status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu')
");

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "isssssdssi",
    $customer_id_val,
    $nama_pengirim,
    $nomor_telepon,
    $alamat_pickup,
    $alamat_tujuan,
    $jenis_barang,
    $berat_val,
    $layanan,
    $catatan,
    $harga_val
);

// Menjalankan query
if (mysqli_stmt_execute($stmt)) {
    $id_pesanan_baru = mysqli_insert_id($koneksi);
    header("Location: customer.php?pesan=berhasil&id=" . $id_pesanan_baru);
    exit;
} else {
    echo "Pesanan gagal disimpan: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>