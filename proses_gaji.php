<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Token keamanan tidak valid. Silakan coba lagi.');
    header("Location: index.php");
    exit;
}

$id = filter_var($_POST['karyawan_id'] ?? null, FILTER_VALIDATE_INT);
$potongan = filter_var($_POST['potongan'] ?? null, FILTER_VALIDATE_FLOAT);
$tanggal = $_POST['tanggal'] ?? '';

$date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);

if (!$id || $potongan === false || $potongan < 0 || !$date || $date->format('Y-m-d') !== $tanggal) {
    set_flash('error', 'Data penggajian tidak valid.');
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT nama, gaji_pokok, tunjangan FROM karyawan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$karyawan = $stmt->get_result()->fetch_assoc();

if (!$karyawan) {
    set_flash('error', 'Karyawan tidak ditemukan.');
    header("Location: index.php");
    exit;
}

// Cegah penggajian ganda pada bulan & tahun yang sama
$tahun = $date->format('Y');
$bulan = $date->format('m');
$cek = $conn->prepare(
    "SELECT id FROM penggajian WHERE karyawan_id = ? AND YEAR(tanggal) = ? AND MONTH(tanggal) = ? LIMIT 1"
);
$cek->bind_param("iii", $id, $tahun, $bulan);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    set_flash('error', "Karyawan '{$karyawan['nama']}' sudah digaji pada periode {$bulan}-{$tahun}.");
    header("Location: index.php");
    exit;
}

$gaji_pokok = (float)$karyawan['gaji_pokok'];
$tunjangan  = (float)$karyawan['tunjangan'];
$total_kotor = $gaji_pokok + $tunjangan;

if ($potongan > $total_kotor) {
    set_flash('error', 'Potongan melebihi total gaji (Gaji Pokok + Tunjangan).');
    header("Location: index.php");
    exit;
}

$gaji_bersih = $total_kotor - $potongan;

$simpan = $conn->prepare(
    "INSERT INTO penggajian (karyawan_id, tanggal, gaji_pokok, tunjangan, potongan, gaji_bersih)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$simpan->bind_param("isdddd", $id, $tanggal, $gaji_pokok, $tunjangan, $potongan, $gaji_bersih);
$simpan->execute();

set_flash('success', "Penggajian untuk '{$karyawan['nama']}' berhasil disimpan. Gaji bersih: " . rupiah($gaji_bersih));
header("Location: index.php");
exit;