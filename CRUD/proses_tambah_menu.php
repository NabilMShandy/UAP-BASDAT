<?php
include '../main/koneksi.php';

$nama_menu = $_POST['nama_menu'];
$kategori = $_POST['kategori'];
$harga = $_POST['harga'];
$stok_menu = $_POST['stok_menu'];
$id_staff = $_POST['id_staff'];

$insert = mysqli_query($conn, "INSERT INTO menu (nama_menu, kategori, harga, stok_menu, id_staff) VALUES ('$nama_menu', '$kategori', '$harga', '$stok_menu', '$id_staff')");

if ($insert) {
    header("Location: menu.php");
} else {
    echo "Gagal tambah data!";
}
?>