<?php

$koneksi = mysqli_connect("localhost", "root", "", "logitech");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>