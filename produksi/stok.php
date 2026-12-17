<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['produksi']);

$sukses = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_bahan = (int) ($_POST['id_bahan'] ?? 0);
    $tambah   = (float) ($_POST['tambah_stok'] ?? 0);
    if ($id_bahan > 0 && $tambah > 0) {
        $upd = $pdo->prepare("UPDATE bahan_baku SET stok_saat_ini = stok_saat_ini + ? WHERE id_bahan = ?");
        $upd->execute([$tambah, $id_bahan]);
        $sukses = 'Stok bahan baku berhasil ditambahkan.';
    }
}

$bahanList = $pdo->query("SELECT * FROM bahan_baku ORDER BY nama_bahan ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bahan Baku - Kue Lokal Borneo</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20261218-1">
</head>
<body>
    <div class="topbar">
        <div class="topbar-brand">
            <span class="topbar-badge">KLB</span>
            <span>Kue Lokal Borneo &mdash; Stok Bahan Baku</span>
        </div>
        <div class="topbar-nav">
            <a href="index.php">Antrean Produksi</a>
            <a href="stok.php" class="active">Stok Bahan Baku</a>
            <a href="../actions/auth_logout.php" class="logout-link">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if ($sukses): ?><div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div><?php endif; ?>

        <div class="card">
            <h2>Daftar & Tambah Stok Bahan Baku</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Bahan</th>
                        <th>Stok Saat Ini</th>
                        <th>Batas Minimum</th>
                        <th>Status</th>
                        <th>Tambah Stok Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bahanList as $b): ?>
                        <?php $kurang = $b['stok_saat_ini'] <= $b['batas_minimum']; ?>
                        <tr class="<?= $kurang ? 'menipis' : '' ?>">
                            <td><?= htmlspecialchars($b['nama_bahan']) ?></td>
                            <td><?= number_format($b['stok_saat_ini'], 0, ',', '.') ?> <?= htmlspecialchars($b['satuan']) ?></td>
                            <td><?= number_format($b['batas_minimum'], 0, ',', '.') ?> <?= htmlspecialchars($b['satuan']) ?></td>
                            <td><?= $kurang ? 'Menipis!' : 'Aman' ?></td>
                            <td>
                                <form method="POST" style="display:flex; gap:6px; align-items:center;">
                                    <input type="hidden" name="id_bahan" value="<?= $b['id_bahan'] ?>">
                                    <input type="number" name="tambah_stok" min="1" step="any" placeholder="Jumlah" style="width:100px; padding:5px;" required>
                                    <button type="submit" class="btn btn-sm">+ Tambah</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>