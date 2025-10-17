<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'koneksi_pegawai.php';

$username = $_POST['username'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(["isSuccess"=>false, "message"=>"Data tidak lengkap"]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
    $stmt->execute([$username,$email,$password]);
    echo json_encode(["isSuccess"=>true, "message"=>"Register berhasil"]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess"=>false, "message"=>"Gagal register: ".$e->getMessage()]);
}
?>
