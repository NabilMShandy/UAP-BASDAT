<?php
include '../main/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM staff");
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
            <strong class="style=" font-weight: bold;>Restoran Senopati</strong>
            <hr>
            <div class="mb-3">
                <a href="staff.php" class="btn btn-primary active">Staff</a>
                <a href="stok_bahan.php" class="btn btn-outline-primary">Stok Bahan</a>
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
                            <th>ID Staff</th>
                            <th>Nama Staff</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                            <tr>
                                <td><?= $row['id_staff']; ?></td>
                                <td><?= $row['nama_staff']; ?></td>
                                <td><?= $row['username']; ?></td>
                                <td><?= $row['role']; ?></td>
                                <td>
                                    <a href="edit_staff.php?id=<?= $row['id_staff']; ?>"
                                        class="btn btn-sm btn-warning">Update</a>
                                    <a href="proses_delete_staff.php?id=<?= $row['id_staff']; ?>"
                                        class="btn btn-sm btn-danger ms-2"
                                        onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a href="tambah_staff.php" class="btn btn-success mt-3">Tambah Staff</a>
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