<?php
include '../main/koneksi.php';

$id_stok = $_POST['id_stok'];
$nama_bahan = $_POST['nama_bahan'];
$jumlah_stok = $_POST['jumlah_stok'];
$satuan = $_POST['satuan'];
$tanggal_update = $_POST['tanggal_update'];

$update = mysqli_query($conn, "UPDATE stok_bahan SET nama_bahan='$nama_bahan', jumlah_stok='$jumlah_stok', satuan='$satuan', tanggal_update='$tanggal_update' WHERE id_stok=$id_stok");

if ($update) {
    header("Location: stok_bahan.php");
} else {
    echo "Gagal update data!";
}