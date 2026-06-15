<?php
$conn = mysqli_connect("localhost", "root", "", "restoran_senopati");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}