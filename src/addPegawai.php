<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'koneksi_pegawai.php';

$nama = $_POST['nama'] ?? '';
$jabatan = $_POST['jabatan'] ?? '';
$gaji = $_POST['gaji'] ?? '';

if(!$nama || !$jabatan || !$gaji){
    echo json_encode(["isSuccess"=>false,"message"=>"Data belum lengkap"]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO pegawai (nama,jabatan,gaji) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $jabatan, $gaji]);
    echo json_encode(["isSuccess"=>true,"message"=>"Pegawai berhasil ditambahkan"]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess"=>false,"message"=>"Gagal tambah: ".$e->getMessage()]);
}
?>
