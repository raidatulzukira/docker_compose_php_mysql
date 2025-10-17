<?php
$host = "db";
$db   = "db_pegawai";
$user = "root";
$pass = "root123";

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4",
                   $user, $pass,
                   [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess"=>false, "message"=>"Koneksi gagal: ".$e->getMessage()]);
    exit;
}
?>
