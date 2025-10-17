<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'koneksi_pegawai.php';

// Ambil input dari body
$usernameOrEmail = $_POST['username'] ?? ''; // bisa username atau email
$password        = $_POST['password'] ?? '';

if (!$usernameOrEmail || !$password) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Username/email dan password harus diisi"
    ]);
    exit;
}

try {
    // Query cek login bisa pakai username ATAU email
    $stmt = $pdo->prepare("
        SELECT * FROM users 
        WHERE (username = ? OR email = ?) 
          AND password = ?
    ");
    $stmt->execute([$usernameOrEmail, $usernameOrEmail, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo json_encode([
            "isSuccess" => true,
            "message" => "Login sukses",
            "data" => $user
        ]);
    } else {
        echo json_encode([
            "isSuccess" => false,
            "message" => "Username/email atau password salah"
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Query gagal: " . $e->getMessage()
    ]);
}
?>
