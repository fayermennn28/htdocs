<?php
header('Content-Type: application/json; charset=utf-8');
$targetDir = "uploads/";
if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

if (isset($_FILES['file']['name'])) {
    $fileName = time() . '_' . basename($_FILES['file']['name']);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
        echo json_encode([
            "success" => true,
            "file_name" => $fileName,
            "file_url" => "http://192.168.1.5/biodata_api/uploads/$fileName"
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal memindahkan file"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "File tidak ditemukan"]);
}
?>
