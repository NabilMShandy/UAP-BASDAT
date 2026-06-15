<?php
include '../main/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM stok_bahan WHERE id_stok = $id");
$row = mysqli_fetch_assoc($data);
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
        <h3>Update Stok</h3>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="proses_edit_stok.php">
                    <input type="hidden" name="id_stok" value="<?= $row['id_stok']; ?>">

                    <div class="mb-3">
                        <label>Nama Bahan</label>
                        <input type="text" name="nama_bahan" class="form-control" value="<?= $row['nama_bahan']; ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Stok</label>
                        <input type="text" name="jumlah_stok" class="form-control" value="<?= $row['jumlah_stok']; ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" value="<?= $row['satuan']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal Update</label>
                        <input type="text" name="tanggal_update" class="form-control"
                            value="<?= $row['tanggal_update']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="stok_bahan.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>