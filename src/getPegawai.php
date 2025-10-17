<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'koneksi_pegawai.php';

try {
    $stmt = $pdo->query("SELECT * FROM pegawai ORDER BY id DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["isSuccess"=>true,"message"=>"Berhasil tampil","data"=>$rows]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess"=>false,"message"=>"Gagal ambil data: ".$e->getMessage()]);
}
?>
