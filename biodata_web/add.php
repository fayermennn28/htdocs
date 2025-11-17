<?php
include "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $status_mahasiswa = $_POST['status_mahasiswa'];
    $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";

    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../biodata_api/uploads/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $foto = basename($_FILES["foto"]["name"]);
        }
    }

    $query = "INSERT INTO biodata (nama, email, umur, jenis_kelamin, status_mahasiswa, hobi, foto)
              VALUES ('$nama','$email','$umur','$jenis_kelamin','$status_mahasiswa','$hobi','$foto')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Data berhasil ditambahkan'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menambahkan data'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Biodata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-success text-white text-center">
            <h4 class="m-0">Tambah Biodata Mahasiswa</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Umur</label>
                    <input type="number" name="umur" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Mahasiswa</label>
                    <select name="status_mahasiswa" class="form-select" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Cuti">Cuti</option>
                        <option value="Lulus">Lulus</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hobi</label><br>
                    <?php
                    $daftar_hobi = ["Membaca", "Menulis", "Olahraga", "Gaming"];
                    foreach ($daftar_hobi as $h) {
                        echo "<div class='form-check form-check-inline'>
                                <input class='form-check-input' type='checkbox' name='hobi[]' value='$h'>
                                <label class='form-check-label'>$h</label>
                              </div>";
                    }
                    ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
