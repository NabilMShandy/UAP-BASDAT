<?php
include '../main/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu = $id");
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
        <h3>Update Menu</h3>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="proses_edit_menu.php">
                    <input type="hidden" name="id_menu" value="<?= $row['id_menu']; ?>">

                    <div class="mb-3">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_menu" class="form-control" value="<?= $row['nama_menu']; ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?= $row['kategori']; ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="text" name="harga" class="form-control" value="<?= $row['harga']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok Menu</label>
                        <input type="text" name="stok_menu" class="form-control" value="<?= $row['stok_menu']; ?>"
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="stok_bahan.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>