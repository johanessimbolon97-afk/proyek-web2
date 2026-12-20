<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nip = trim($_POST['nip']);
    $nama = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);
    $gaji = (float) $_POST['gaji_pokok'];
    $tunjangan = (float) $_POST['tunjangan'];

    $stmt = $conn->prepare(
        "INSERT INTO karyawan
        (nip, nama, jabatan, gaji_pokok, tunjangan)
        VALUES (?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Kesalahan SQL: " . $conn->error);
    }

    $stmt->bind_param(
        "sssdd",
        $nip,
        $nama,
        $jabatan,
        $gaji,
        $tunjangan
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Gagal menambahkan karyawan: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Tambah Data Karyawan</h1>

    <?php if ($pesan != ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>NIP Karyawan</label>
        <input type="text" name="nip" required>

        <label>Nama Karyawan</label>
        <input type="text" name="nama" required>

        <label>Jabatan</label>
        <input type="text" name="jabatan" required>

        <label>Gaji Pokok</label>
        <input type="number" name="gaji_pokok"
               min="0" step="0.01" required>

        <label>Tunjangan</label>
        <input type="number" name="tunjangan"
               min="0" step="0.01" value="0" required>

        <button type="submit">
            Simpan Karyawan
        </button>

    </form>

    <br>

    <a href="index.php">Kembali ke Daftar Karyawan</a>

</div>

</body>
</html>