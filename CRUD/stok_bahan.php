<?php
include '../main/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM stok_bahan");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="stylesheet" href="../main/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
</head>

<body class="bg-light">

    <div class="container mt-4">

        <div class="mb-4">
            <h3 class="fw-bold">Sistem Informasi Manajemen Restoran</h3>
            <strong style="font-weight: bold;">Restoran Senopati</strong>
            <hr>
            <div class="mb-3">
                <a href="staff.php" class="btn btn-outline-primary">Staff</a>
                <a href="stok_bahan.php" class="btn btn-primary active">Stok Bahan</a>
                <a href="menu.php" class="btn btn-outline-primary">Menu</a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header">
                <strong>Dashboard</strong>
            </div>
            <div class="card-body">
                <table id="Table" class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Stok</th>
                            <th>Nama Bahan</th>
                            <th>Jumlah Stok</th>
                            <th>Satuan</th>
                            <th>Tanggal Update</th>
                            <th>ID Staff</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                            <tr>
                                <td><?= $row['id_stok']; ?></td>
                                <td><?= $row['nama_bahan']; ?></td>
                                <td><?= $row['jumlah_stok']; ?></td>
                                <td><?= $row['satuan']; ?></td>
                                <td><?= $row['tanggal_update']; ?></td>
                                <td><?= $row['id_staff']; ?></td>
                                <td>
                                    <a href="edit_stok_bahan.php?id=<?= $row['id_stok']; ?>"
                                        class="btn btn-sm btn-warning ms-2">Update</a>
                                    <a href="proses_delete_stok.php?id=<?= $row['id_stok']; ?>"
                                        class="btn btn-sm btn-danger ms-2"
                                        onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a href="tambah_stok_bahan.php" class="btn btn-success mt-3">Tambah Stok Bahan</a>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $('#Table').DataTable();
        });
    </script>
</body>

</html>