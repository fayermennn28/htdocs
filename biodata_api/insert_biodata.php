<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $umur = $_POST['umur'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $status_mahasiswa = $_POST['status_mahasiswa'] ?? '';
    $hobi = $_POST['hobi'] ?? '';
    $foto = '';

    // ✅ Cek jika Flutter kirim via Multipart
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
            $foto = $fileName;
        }
    }

    // ✅ Simpan ke database
    $stmt = $conn->prepare("INSERT INTO mahasiswa (nama, email, umur, jenis_kelamin, status_mahasiswa, hobi, foto) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissss", $nama, $email, $umur, $jenis_kelamin, $status_mahasiswa, $hobi, $foto);
    $success = $stmt->execute();

    // ✅ Kirim JSON balik ke Flutter / Web
    echo json_encode([
        "success" => $success,
        "foto" => $foto,
        "foto_url" => !empty($foto) ? "http://192.168.1.5/biodata_api/uploads/$foto" : null
    ]);
}
?>
