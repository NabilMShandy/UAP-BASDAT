<?php
include '../main/koneksi.php';

$id_menu = $_POST['id_menu'];
$nama_menu = $_POST['nama_menu'];
$kategori = $_POST['kategori'];
$harga = $_POST['harga'];
$stok_menu = $_POST['stok_menu'];

$update = mysqli_query($conn, "UPDATE menu SET nama_menu='$nama_menu', kategori='$kategori', harga='$harga', stok_menu='$stok_menu' WHERE id_menu=$id_menu");

if ($update) {
    header("Location: menu.php");
} else {
    echo "Gagal update data!";
}