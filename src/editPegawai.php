<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'koneksi_pegawai.php';

$id = $_POST['id'] ?? '';
$nama = $_POST['nama'] ?? '';
$jabatan = $_POST['jabatan'] ?? '';
$gaji = $_POST['gaji'] ?? '';

if (!$id || !$nama || !$jabatan || !$gaji) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Data belum lengkap"
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE pegawai SET nama=?, jabatan=?, gaji=? WHERE id=?");
    $stmt->execute([$nama, $jabatan, $gaji, $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            "isSuccess" => true,
            "message" => "Data pegawai berhasil diupdate"
        ]);
    } else {
        echo json_encode([
            "isSuccess" => false,
            "message" => "Tidak ada data yang diubah (cek id atau nilai sama)"
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Gagal update: " . $e->getMessage()
    ]);
}
?>
