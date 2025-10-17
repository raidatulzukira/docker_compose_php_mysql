<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'koneksi_pegawai.php';

$id = $_POST['id'] ?? '';

try {
    $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode(["isSuccess"=>true,"message"=>"Pegawai berhasil dihapus"]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess"=>false,"message"=>"Gagal hapus: ".$e->getMessage()]);
}
?>
