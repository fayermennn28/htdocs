<?php
include 'config.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // hapus file foto di folder uploads
    $res = $conn->query("SELECT foto FROM mahasiswa WHERE id=$id");
    if ($res && $r = $res->fetch_assoc()) {
        if (!empty($r['foto'])) {
            $file = __DIR__ . "/../biodata_api/uploads/" . $r['foto'];
            if (file_exists($file)) @unlink($file);
        }
    }
    $conn->query("DELETE FROM mahasiswa WHERE id=$id");
}
header("Location: index.php");
exit;
?>
