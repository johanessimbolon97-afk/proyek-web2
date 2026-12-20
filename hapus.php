<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conn->prepare(
        "DELETE FROM karyawan WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    }

    echo "Data gagal dihapus. Karyawan mungkin sudah memiliki riwayat gaji.";
}
?>