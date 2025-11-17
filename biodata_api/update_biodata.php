<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $umur = $_POST['umur'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $status_mahasiswa = $_POST['status_mahasiswa'] ?? '';
    $hobi = $_POST['hobi'] ?? '';
    $foto = $_POST['foto_lama'] ?? '';

    // ✅ Upload foto baru jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
            $foto = $fileName;
        }
    }

    // ✅ Update data
    $stmt = $conn->prepare("UPDATE mahasiswa SET nama=?, email=?, umur=?, jenis_kelamin=?, status_mahasiswa=?, hobi=?, foto=? WHERE id=?");
    $stmt->bind_param("ssissssi", $nama, $email, $umur, $jenis_kelamin, $status_mahasiswa, $hobi, $foto, $id);
    $success = $stmt->execute();

    // ✅ Response JSON
    echo json_encode([
        "success" => $success,
        "foto" => $foto,
        "foto_url" => !empty($foto) ? "http://192.168.1.5/biodata_api/uploads/$foto" : null
    ]);
}
?>
