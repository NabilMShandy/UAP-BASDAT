<?php
include '../main/koneksi.php';

$id_menu = $_GET['id'];

$delete = mysqli_query($conn, "DELETE FROM menu WHERE id_menu = $id_menu");

if ($delete) {
    header("Location: menu.php");
} else {
    echo "Gagal hapus data!";
}
?>