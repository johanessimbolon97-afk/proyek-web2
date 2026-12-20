<?php
include 'config.php';

$data = $conn->query(
    "SELECT penggajian.*, karyawan.nama,
            karyawan.nip, karyawan.jabatan
     FROM penggajian
     JOIN karyawan
     ON penggajian.karyawan_id = karyawan.id
     ORDER BY penggajian.id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Penggajian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Riwayat Penggajian</h1>

    <a href="index.php" class="btn">Kembali</a>

    <table>
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Periode</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Bonus</th>
            <th>Potongan</th>
            <th>Total Gaji</th>
            <th>Tanggal</th>
        </tr>

        <?php $no = 1; ?>

        <?php while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nip']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['jabatan']) ?></td>
            <td><?= htmlspecialchars($row['periode']) ?></td>
            <td>Rp <?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['tunjangan'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['bonus'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['potongan'], 0, ',', '.') ?></td>
            <td><b>Rp <?= number_format($row['total_gaji'], 0, ',', '.') ?></b></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>