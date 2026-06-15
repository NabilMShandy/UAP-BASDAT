<?php
include '../main/koneksi.php';

$id_stok = $_GET['id'];

$delete = mysqli_query($conn, "DELETE FROM stok_bahan WHERE id_stok = $id_stok");

if ($delete) {
    header("Location: stok_bahan.php");
} else {
    echo "Gagal hapus data!";
}
?>