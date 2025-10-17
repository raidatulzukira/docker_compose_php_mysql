<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include 'index.php';

try {
    $sql = "SELECT * FROM berita";
    $stmt = $pdo->query($sql);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($rows) {
        $response = [
            "isSuccess" => true,
            "message"   => "Berhasil menampilkan Berita",
            "data"      => $rows
        ];
    } else {
        $response = [
            "isSuccess" => false,
            "message"   => "Tidak ada berita",
            "data"      => null
        ];
    }
} catch (PDOException $e) {
    $response = [
        "isSuccess" => false,
        "message"   => "Query gagal: " . $e->getMessage(),
        "data"      => null
    ];
}

echo json_encode($response);
?>