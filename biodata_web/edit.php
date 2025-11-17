<?php
include "config.php";

// Pastikan ID dikirim via URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan di URL'); window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$query = "SELECT * FROM mahasiswa WHERE id=$id"; // ✅ ubah sesuai nama tabel kamu
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<script>alert('Query gagal dijalankan: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);
if (!$data) {
    echo "<script>alert('Data tidak ditemukan di database'); window.location='index.php';</script>";
    exit;
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $status_mahasiswa = $_POST['status_mahasiswa'];
    $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";

    $foto = $data['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../biodata_api/uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . '_' . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $foto = $file_name;
        }
    }

    $update = "UPDATE mahasiswa SET 
        nama='$nama',
        email='$email',
        umur='$umur',
        jenis_kelamin='$jenis_kelamin',
        status_mahasiswa='$status_mahasiswa',
        hobi='$hobi',
        foto='$foto'
        WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('✅ Data berhasil diperbarui'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Biodata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white text-center">
      <h4>Edit Biodata Mahasiswa</h4>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Umur</label>
          <input type="number" name="umur" value="<?= htmlspecialchars($data['umur']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select" required>
            <option value="Laki-laki" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
            <option value="Perempuan" <?= $data['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Status Mahasiswa</label>
          <select name="status_mahasiswa" class="form-select" required>
            <option value="Aktif" <?= $data['status_mahasiswa']=='Aktif'?'selected':'' ?>>Aktif</option>
            <option value="Cuti" <?= $data['status_mahasiswa']=='Cuti'?'selected':'' ?>>Cuti</option>
            <option value="Lulus" <?= $data['status_mahasiswa']=='Lulus'?'selected':'' ?>>Lulus</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Hobi</label><br>
          <?php
          $hobi_terpilih = explode(", ", $data['hobi']);
          $daftar_hobi = ["Membaca", "Menulis", "Olahraga", "Gaming"];
          foreach ($daftar_hobi as $h) {
              $checked = in_array($h, $hobi_terpilih) ? 'checked' : '';
              echo "<div class='form-check form-check-inline'>
                      <input class='form-check-input' type='checkbox' name='hobi[]' value='$h' $checked>
                      <label class='form-check-label'>$h</label>
                    </div>";
          }
          ?>
        </div>
        <div class="mb-3">
          <label class="form-label">Foto</label><br>
          <?php if (!empty($data['foto'])): ?>
            <img src="../biodata_api/uploads/<?= $data['foto'] ?>" width="100" class="rounded mb-2 border">
          <?php endif; ?>
          <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <div class="d-flex justify-content-between">
          <a href="index.php" class="btn btn-secondary">Kembali</a>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
