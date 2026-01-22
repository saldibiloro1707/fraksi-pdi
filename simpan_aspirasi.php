<?php
include "config/koneksi.php";

$nama     = $_POST['nama'];
$kategori = $_POST['kategori'];
$isi      = $_POST['isi'];

$query = mysqli_query($koneksi, "INSERT INTO aspirasi 
(nama, kategori, isi, status) 
VALUES 
('$nama','$kategori','$isi','baru')");

if ($query) {
    echo "<script>alert('Aspirasi berhasil dikirim');window.location='index.php';</script>";
} else {
    echo mysqli_error($koneksi);
}
