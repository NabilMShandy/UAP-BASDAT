<?php
include '../main/koneksi.php';

$nama_bahan = $_POST['nama_bahan'];
$jumlah_stok = $_POST['jumlah_stok'];
$satuan = $_POST['satuan'];
$tanggal_update = $_POST['tanggal_update'];
$id_staff = $_POST['id_staff'];

$insert = mysqli_query($conn, "INSERT INTO stok_bahan (nama_bahan, jumlah_stok, satuan, tanggal_update, id_staff) VALUES ('$nama_bahan', '$jumlah_stok', '$satuan', '$tanggal_update', '$id_staff')");

if ($insert) {
    header("Location: stok_bahan.php");
} else {
    echo "Gagal tambah data!";
}
?>