
<?php
include "../koneksi.php";

mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)
");

$username = "admin";
$password = password_hash("Admin123!", PASSWORD_DEFAULT);

$cek = mysqli_prepare($koneksi, "SELECT id FROM admin WHERE username = ?");
mysqli_stmt_bind_param($cek, "s", $username);
mysqli_stmt_execute($cek);
$hasil = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($hasil) == 0) {
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO admin (username, password) VALUES (?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);

    echo "Akun admin berhasil dibuat!";
} else {
    echo "Akun admin sudah tersedia.";
}
?>
