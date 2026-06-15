<?php
include '../main/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../main/style.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Tambah Stok Bahan</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="proses_tambah_stok.php">
                <div class="mb-3">
                    <label>Nama Bahan</label>
                    <input type="text" name="nama_bahan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Stok</label>
                    <input type="text" name="jumlah_stok" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Satuan</label>
                    <input type="text" name="satuan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Update</label>
                    <input type="text" name="tanggal_update" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>id staff</label>
                    <input type="text" name="id_staff" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="stok_bahan.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>