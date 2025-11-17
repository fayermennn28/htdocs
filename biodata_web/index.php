<?php
include 'config.php';
$result = $conn->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Biodata Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-success"><i class="bi bi-people-fill"></i> Daftar Biodata Mahasiswa</h2>
    <a href="add.php" class="btn btn-success btn-lg shadow-sm">
      <i class="bi bi-plus-lg"></i> Tambah Data
    </a>
  </div>

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-4">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-success">
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Umur</th>
              <th>Jenis Kelamin</th>
              <th>Status</th>
              <th>Hobi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php $no = 1; while ($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= $no++; ?></td>
              <td>
                <?php if (!empty($row['foto'])): ?>
                  <img src="../biodata_api/uploads/<?= htmlspecialchars($row['foto']); ?>" 
                       alt="Foto" class="rounded-circle" width="50" height="50">
                <?php else: ?>
                  <span class="text-muted fst-italic">Belum ada</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td><?= htmlspecialchars($row['email']); ?></td>
              <td><?= htmlspecialchars($row['umur']); ?></td>
              <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
              <td><?= htmlspecialchars($row['status_mahasiswa']); ?></td>
              <td><?= htmlspecialchars($row['hobi']); ?></td>
              <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <a href="delete.php?id=<?= $row['id']; ?>" 
                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                   class="btn btn-outline-danger btn-sm">
                  <i class="bi bi-trash3"></i> Hapus
                </a>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
