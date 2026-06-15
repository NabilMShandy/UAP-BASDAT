<?php
include '../main/koneksi.php';

$id_staff = $_GET['id'];

$delete = mysqli_query($conn, "DELETE FROM staff WHERE id_staff = $id_staff");

if ($delete) {
    header("Location: staff.php");
} else {
    echo "Gagal hapus data!";
}
?>