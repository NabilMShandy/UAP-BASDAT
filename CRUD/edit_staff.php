<?php
include '../main/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM staff WHERE id_staff = $id");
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
        <h3>Update Staff</h3>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="proses_edit_staff.php">
                    <input type="hidden" name="id_staff" value="<?= $row['id_staff']; ?>">

                    <div class="mb-3">
                        <label>Nama Staff</label>
                        <input type="text" name="nama_staff" class="form-control" value="<?= $row['nama_staff']; ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $row['username']; ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <input type="text" name="role" class="form-control" value="<?= $row['role']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="staff.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>