<?php
include '../main/koneksi.php';

$id_staff = $_POST['id_staff'];
$nama_staff = $_POST['nama_staff'];
$username = $_POST['username'];
$kata_sandi = $_POST['kata_sandi'];
$role = $_POST['role'];

$insert = mysqli_query($conn, "INSERT INTO staff (id_staff, nama_staff, username, kata_sandi, role) VALUES ('$id_staff', '$nama_staff', '$username', '$kata_sandi', '$role')");

if ($insert) {
    header("Location: staff.php");
} else {
    echo "Gagal tambah data!";
}
?>