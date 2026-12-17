<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['pemilik']);

$rekapBahan = $pdo->query("
    SELECT b.nama_bahan, b.satuan, SUM(l.jumlah_terpakai) AS total_terpakai
    FROM log_produksi l
    JOIN bahan_baku b ON b.id_bahan = l.id_bahan
    GROUP BY b.id_bahan, b.nama_bahan, b.satuan
    ORDER BY total_terpakai DESC
")->fetchAll();

$laporanPesanan = $pdo->query("
    SELECT p.kode_pesanan, p.tgl_pesan, p.tgl_ambil, u.nama AS pelanggan, pr.nama_produk, d.jumlah, p.total_harga, p.status
    FROM pesanan p
    JOIN users u ON u.id_user = p.id_user
    JOIN detail_pesanan d ON d.id_pesanan = p.id_pesanan
    JOIN produk pr ON pr.id_produk = d.id_produk
    ORDER BY p.id_pesanan DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Rekap - Kue Lokal Borneo</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20261218-1">
</head>
<body>
    <div class="topbar">
        <div class="topbar-brand">
            <span class="topbar-badge">KLB</span>
            <span>Kue Lokal Borneo &mdash; Laporan &amp; Rekap</span>
        </div>
        <div class="topbar-nav">
            <a href="index.php">Dashboard</a>
            <a href="produk.php">Kelola Produk</a>
            <a href="laporan.php" class="active">Laporan &amp; Rekap</a>
            <a href="../actions/auth_logout.php" class="logout-link">Logout</a>
        </div>
    </div>

    <div class="container">
        <button class="btn-print" onclick="window.print()">Cetak Laporan</button>

        <div class="card" style="margin-bottom: 20px;">
            <h2>Rekap Total Penggunaan Bahan Baku</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Bahan Baku</th>
                        <th>Total Terpakai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekapBahan)): ?>
                        <tr><td colspan="2" style="text-align:center;">Belum ada catatan produksi.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rekapBahan as $rb): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($rb['nama_bahan']) ?></strong></td>
                        <td><?= number_format($rb['total_terpakai'], 0, ',', '.') ?> <?= htmlspecialchars($rb['satuan']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Laporan Seluruh Pesanan</h2>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tgl Pesan</th>
                        <th>Tgl Ambil</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($laporanPesanan as $lp): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($lp['kode_pesanan']) ?></strong></td>
                        <td><?= htmlspecialchars($lp['tgl_pesan']) ?></td>
                        <td><?= htmlspecialchars($lp['tgl_ambil']) ?></td>
                        <td><?= htmlspecialchars($lp['pelanggan']) ?></td>
                        <td><?= htmlspecialchars($lp['nama_produk']) ?></td>
                        <td><?= (int) $lp['jumlah'] ?></td>
                        <td>Rp <?= number_format($lp['total_harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($lp['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>