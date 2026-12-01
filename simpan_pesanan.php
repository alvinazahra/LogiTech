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
$metode_pembayaran = trim($_POST['metode_pembayaran'] ?? 'COD');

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

if (!in_array($layanan, ['pickup', 'packing'], true)) {
    die("Jenis layanan tidak valid.");
}

if (!in_array($metode_pembayaran, ['QRIS', 'Cash', 'COD'], true)) {
    die("Metode pembayaran tidak valid.");
}

// Proses upload bukti pembayaran jika ada file dipilih
$bukti_pembayaran = '';
if (isset($_FILES['bukti_pembayaran']) && ($_FILES['bukti_pembayaran']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['bukti_pembayaran']['error'] !== UPLOAD_ERR_OK) {
        die("Gagal mengupload bukti pembayaran.");
    }

    $maxBytes = 3 * 1024 * 1024; // 3 MB
    if (($_FILES['bukti_pembayaran']['size'] ?? 0) > $maxBytes) {
        die("Ukuran bukti pembayaran maksimal 3 MB.");
    }

    $ext = strtolower(pathinfo($_FILES['bukti_pembayaran']['name'] ?? '', PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        die("Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.");
    }

    $uploadDir = __DIR__ . "/uploads/bukti_pembayaran";
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
        die("Gagal membuat folder penyimpanan bukti pembayaran.");
    }

    $namaFileBaru = "bukti_" . (int) $customer_id . "_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
    $targetPath = $uploadDir . "/" . $namaFileBaru;

    if (!move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $targetPath)) {
        die("Gagal menyimpan file bukti pembayaran.");
    }

    $bukti_pembayaran = "uploads/bukti_pembayaran/" . $namaFileBaru;
}

// Sisipkan info metode & bukti pembayaran ke catatan agar tersimpan di database tanpa ubah struktur tabel
$catatanBersih = preg_replace('/\s*\[(Metode|Bukti):[^\]]*\]/i', '', $catatan);
$catatanBersih = trim((string) $catatanBersih);
$metaBayar = "[Metode: " . $metode_pembayaran . "]" . ($bukti_pembayaran !== '' ? " [Bukti: " . $bukti_pembayaran . "]" : "");
$catatanSimpan = ($catatanBersih !== '' ? $catatanBersih . " " : "") . $metaBayar;

$berat_val = (float) $berat;
$harga_val = (int) $harga;
$customer_id_val = (int) $customer_id;
$status_awal = 'Menunggu';

// Menyimpan pesanan ke database menggunakan kolom standar tabel pesanan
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
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "isssssdssis",
    $customer_id_val,
    $nama_pengirim,
    $nomor_telepon,
    $alamat_pickup,
    $alamat_tujuan,
    $jenis_barang,
    $berat_val,
    $layanan,
    $catatanSimpan,
    $harga_val,
    $status_awal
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