<?php
include '../main/koneksi.php';

$id_staff = $_POST['id_staff'];
$nama_staff = $_POST['nama_staff'];
$username = $_POST['username'];
$role = $_POST['role'];

$update = mysqli_query($conn, "UPDATE staff SET nama_staff='$nama_staff', username='$username', role='$role' WHERE id_staff=$id_staff");

if ($update) {
    header("Location: staff.php");
} else {
    echo "Gagal update data!";
}