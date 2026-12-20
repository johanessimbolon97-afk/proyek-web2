<?php
$host = "127.0.0.1";
$port = "3307";
$db   = "db_penggajian";
$user = "root";
$pass = "";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $db,
    $port
);

if ($conn->connect_error) {
    die("
    <div style='
        max-width: 600px;
        margin: 24px auto;
        padding: 16px 20px;
        background-color: #fde8e8;
        color: #9b1c1c;
        border: 1px solid #f8b4b4;
        border-left: 5px solid #e02424;
        border-radius: 6px;
        font-family: Arial, sans-serif;
        font-size: 14px;
        line-height: 1.5;
    '>
        <strong>Gagal Terhubung ke Database</strong><br>
        <span>" . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8') . "</span>
    </div>
    ");
}
?>