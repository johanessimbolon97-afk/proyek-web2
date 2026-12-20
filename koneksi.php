<?php
$host = "127.0.0.1";
$port = 3307;
$user = "root";
$password = "";
$database = "db_minimarket_baru"; // arahkan ke DB baru yang sudah dibuat di phpMyAdmin

try {
    $koneksi = new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $user,
        $password
    );

    $koneksi->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>