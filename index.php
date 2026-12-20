<?php
require "koneksi.php";

$flash = get_flash();$csrf = csrf_token();

$data =$conn->query("SELECT * FROM karyawan ORDER BY id DESC");
$karyawan_list = [];
while ($row =$data->fetch_assoc()) {
    $karyawan_list[] =$row;
}

$riwayat =$conn->query(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.tanggal DESC, p.id DESC"
);
$riwayat_list = [];$total_dibayarkan = 0.0;
while ($g =$riwayat->fetch_assoc()) {
    $riwayat_list[] =$g;
    $total_dibayarkan += (float)$g['gaji_bersih'];
}

// Slip gaji yang dipilih untuk dicetak (jika ada parameter ?slip=id)
$slip_data = null;
if (!empty($_GET['slip'])) {
    $slip_id = filter_var($_GET['slip'], FILTER_VALIDATE_INT);
    if ($slip_id) {
        $stmtSlip =$conn->prepare(
            "SELECT p.*, k.nama, k.jabatan
             FROM penggajian p
             JOIN karyawan k ON p.karyawan_id = k.id
             WHERE p.id = ?"
        );
        $stmtSlip->bind_param("i", $slip_id);$stmtSlip->execute();
        $slip_data =$stmtSlip->get_result()->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penggajian Karyawan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fb; margin: 0; color: #222; }
        header { background: #174ea6; color: white; padding: 22px; text-align: center; }
        header p { margin: 6px 0 0; opacity: 0.9; }
        .container { max-width: 1100px; margin: 28px auto; padding: 0 16px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 22px; }
        .stat-box { background: white; padding: 18px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 5px solid #174ea6; }
        .stat-box small { color: #666; display: block; margin-bottom: 6px; }
        .stat-box strong { font-size: 20px; color: #174ea6; }
        .card { background: white; padding: 22px; border-radius: 10px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h2 { margin-top: 0; color: #174ea6; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #174ea6; color: white; }
        tr:nth-child(even) { background: #fafafa; }
        input, select { padding: 10px; margin: 6px 6px 6px 0; border: 1px solid #ccc; border-radius: 5px; }
        button, .btn { background: #174ea6; color: white; padding: 9px 14px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        button:hover, .btn:hover { opacity: 0.92; }
        .danger { background: #c62828; }
        .success { background: #218838; }
        .secondary { background: #455a64; }
        .table-wrap { overflow-x: auto; }

        /* Alert Box */
        .alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .alert-content { display: flex; align-items: center; gap: 8px; }
        .alert-success { background: #e6f4ea; color: #137333; border: 1px solid #a8dab5; border-left: 5px solid #137333; }
        .alert-error { background: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; border-left: 5px solid #c5221f; }
        .alert-close {
            background: transparent;
            color: inherit;
            padding: 2px 8px;
            font-size: 18px;
            line-height: 1;
            border-radius: 4px;
        }
        .alert-close:hover { background: rgba(0, 0, 0, 0.08); opacity: 1; }

        .pick-toolbar {
            margin: 6px 0 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        .preview-box { background: #f8faff; border: 1px dashed #174ea6; padding: 14px; border-radius: 8px; margin: 12px 0; }
        .preview-note { color: #c5221f; font-size: 13px; margin-top: 6px; display: none; }
        .slip-card { border: 2px solid #174ea6; border-radius: 10px; padding: 20px; background: #fff; }
        .slip-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee; }
        .slip-total { display: flex; justify-content: space-between; padding-top: 12px; font-size: 18px; font-weight: bold; color: #218838; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .card, .slip-card { box-shadow: none; border: 1px solid #000; }
        }
    </style>
</head>
<body>

<header class="no-print">
    <h1>Sistem Informasi Penggajian Karyawan</h1>
    <p>Aplikasi PHP dan MySQL — Rumus: Gaji Bersih = Gaji Pokok + Tunjangan − Potongan</p>
</header>

<div class="container">

    <?php if ($flash): ?>
        <?php $isSuccess = ($flash['type'] === 'success'); ?>
        <div id="flashAlert" class="alert <?= $isSuccess ? 'alert-success' : 'alert-error' ?> no-print" role="alert">
            <div class="alert-content">
                <span><?= $isSuccess ? '✔' : '⚠' ?></span>
                <span><strong><?= $isSuccess ? 'Berhasil!' : 'Perhatian!' ?></strong> <?= e($flash['message']) ?></span>
            </div>
            <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="document.getElementById('flashAlert').style.display='none'">&times;</button>
        </div>
    <?php endif; ?>

    <?php if ($slip_data): ?>
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                <h2 style="margin:0;">Simulasi / Slip Gaji Karyawan</h2>
                <div class="no-print">
                    <button type="button" class="success" onclick="window.print()">Cetak Slip</button>
                    <a href="index.php" class="btn secondary">Tutup Slip</a>
                </div>
            </div>
            <div class="slip-card">
                <div style="margin-bottom:12px;">
                    <div style="font-size:12px; color:#666; letter-spacing:1px;">SLIP GAJI RESMI</div>
                    <div style="font-size:22px; font-weight:bold;"><?= e($slip_data['nama']) ?></div>
                    <div style="color:#555;">Jabatan: <?= e($slip_data['jabatan']) ?> \vert{} Tanggal: <?= e($slip_data['tanggal']) ?></div>
                </div>
                <div class="slip-row"><span>Gaji Pokok</span><strong><?= rupiah($slip_data['gaji_pokok']) ?></strong></div>
                <div class="slip-row"><span>Tunjangan</span><strong><?= rupiah($slip_data['tunjangan']) ?></strong></div>
                <div class="slip-row"><span>Potongan</span><strong>− <?= rupiah($slip_data['potongan']) ?></strong></div>
                <div class="slip-total"><span>TOTAL GAJI BERSIH</span><span><?= rupiah($slip_data['gaji_bersih']) ?></span></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="stats no-print">
        <div class="stat-box">
            <small>Total Karyawan</small>
            <strong><?= count($karyawan_list) ?> Orang</strong>
        </div>
        <div class="stat-box">
            <small>Total Transaksi Penggajian</small>
            <strong><?= count($riwayat_list) ?> Transaksi</strong>
        </div>
        <div class="stat-box">
            <small>Total Gaji Bersih Dibayarkan</small>
            <strong><?= rupiah($total_dibayarkan) ?></strong>
        </div>
    </div>

    <div class="card no-print">
        <h2>Tambah Karyawan</h2>
        <form action="tambah_karyawan.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <input type="text" name="nama" placeholder="Nama Karyawan" required>
            <input type="text" name="jabatan" placeholder="Jabatan" required>
            <input type="number" name="gaji_pokok" placeholder="Gaji Pokok" min="0" step="0.01" required>
            <input type="number" name="tunjangan" placeholder="Tunjangan" min="0" step="0.01" required>
            <button type="submit">Simpan</button>
        </form>
    </div>

    <div class="card no-print">
        <h2>Data Karyawan</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Aksi</th>
                </tr>
                <?php if (empty($karyawan_list)): ?>
                    <tr><td colspan="6" style="text-align:center;">Belum ada data karyawan.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($karyawan_list as$row): ?>
                        <?php $confirmMsg = htmlspecialchars(json_encode('Hapus karyawan ' .$row['nama'] . '?'), ENT_QUOTES, 'UTF-8'); ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row['nama']) ?></td>
                            <td><?= e($row['jabatan']) ?></td>
                            <td><?= rupiah($row['gaji_pokok']) ?></td>
                            <td><?= rupiah($row['tunjangan']) ?></td>
                            <td>
                                <form action="hapus_karyawan.php" method="POST" onsubmit="return confirm(<?= $confirmMsg ?>)">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <button type="submit" class="danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="card no-print">
        <h2>Proses Penggajian</h2>
        <form action="proses_gaji.php" method="POST" id="formGaji">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

            <label>Pilih Karyawan & Gaji</label>
            <select name="karyawan_id" id="karyawanSelect" required>
                <option value="">-- Pilih Karyawan --</option>
                <?php foreach ($karyawan_list as$k): ?>
                    <option
                        value="<?= (int)$k['id'] ?>"
                        data-gaji="<?= (float)$k['gaji_pokok'] ?>"
                        data-tunjangan="<?= (float)$k['tunjangan'] ?>"
                    >
                        <?= e($k['nama']) ?> (<?= e($k['jabatan']) ?>) — Gaji: <?= rupiah($k['gaji_pokok']) ?> + Tunjangan: <?= rupiah($k['tunjangan']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>

            <label>Potongan (Rp)</label>
            <input type="number" name="potongan" id="potonganInput" value="0" min="0" step="0.01" required>

            <div class="pick-toolbar">
                <small style="color:#555;">Pick potongan:</small>
                <button type="button" class="secondary pick-potongan" data-potongan="0">Rp 0</button>
                <button type="button" class="secondary pick-potongan" data-potongan="50000">Rp 50.000</button>
                <button type="button" class="secondary pick-potongan" data-potongan="100000">Rp 100.000</button>
                <button type="button" class="secondary" id="resetGajiBtn">Reset Pilihan</button>
            </div>

            <div class="preview-box">
                <div>Gaji Pokok: <strong id="prevGaji">Rp 0</strong> | Tunjangan: <strong id="prevTunjangan">Rp 0</strong> | Potongan: <strong id="prevPotongan">Rp 0</strong></div>
                <div style="margin-top:6px;">Estimasi Gaji Bersih: <strong id="prevBersih" style="color:#218838; font-size:17px;">Rp 0</strong></div>
                <div id="prevWarning" class="preview-note">Catatan: Potongan melebihi Gaji Pokok + Tunjangan sehingga gaji bersih bernilai negatif.</div>
            </div>

            <button class="success" type="submit">Hitung dan Simpan Gaji</button>
        </form>
    </div>

    <div class="card no-print">
        <h2>Riwayat Penggajian</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>