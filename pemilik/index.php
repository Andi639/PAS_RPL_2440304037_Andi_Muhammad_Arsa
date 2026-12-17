<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['pemilik']);

$totalPesanan = (int) $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$totalPendapatan = (int) $pdo->query("SELECT COALESCE(SUM(total_harga), 0) FROM pesanan WHERE status = 'Selesai'")->fetchColumn();
$bahanMenipis = (int) $pdo->query("SELECT COUNT(*) FROM bahan_baku WHERE stok_saat_ini <= batas_minimum")->fetchColumn();

$pesananTerbaru = $pdo->query("
    SELECT p.*, u.nama AS nama_pelanggan, pr.nama_produk, d.jumlah
    FROM pesanan p
    JOIN users u ON u.id_user = p.id_user
    JOIN detail_pesanan d ON d.id_pesanan = p.id_pesanan
    JOIN produk pr ON pr.id_produk = d.id_produk
    ORDER BY p.id_pesanan DESC
    LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemilik Usaha - Kue Lokal Borneo</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20261218-1">
</head>
<body>
    <div class="topbar">
        <div class="topbar-brand">
            <span class="topbar-badge">KLB</span>
            <span>Kue Lokal Borneo &mdash; Dashboard Pemilik</span>
        </div>
        <div class="topbar-nav">
            <a href="index.php" class="active">Dashboard</a>
            <a href="produk.php">Kelola Produk</a>
            <a href="laporan.php">Laporan &amp; Rekap</a>
            <a href="../actions/auth_logout.php" class="logout-link">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">Total Pesanan</div>
                <div class="num"><?= $totalPesanan ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pendapatan (Selesai)</div>
                <div class="num">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Bahan Baku Menipis</div>
                <div class="num" style="color: <?= $bahanMenipis > 0 ? '#b91c1c' : '#15803d' ?>;"><?= $bahanMenipis ?> item</div>
            </div>
        </div>

        <div class="card">
            <h2>Daftar Pesanan Terbaru</h2>
            <div class="table-wrap">
                <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesananTerbaru as $ps): ?>
                        <?php $cls = 'badge-' . strtolower($ps['status']); ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($ps['kode_pesanan']) ?></strong></td>
                            <td><?= htmlspecialchars($ps['nama_pelanggan']) ?></td>
                            <td><?= htmlspecialchars($ps['nama_produk']) ?></td>
                            <td><?= (int) $ps['jumlah'] ?> loyang</td>
                            <td>Rp <?= number_format($ps['total_harga'], 0, ',', '.') ?></td>
                            <td><span class="badge <?= $cls ?>"><?= htmlspecialchars($ps['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</body>
</html>