<?php
// pages/barang/kartu_stok.php
require_once '../../includes/auth.php';
 $page_title = "Kartu Stok Barang";

// Validasi ID Barang
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

 $id = intval($_GET['id']);

// Ambil info barang saat ini
 $stmt_barang = $pdo->prepare("SELECT b.*, k.nama_kategori, s.nama_satuan 
                              FROM barang b 
                              JOIN kategori k ON b.kategori_id = k.id 
                              JOIN satuan s ON b.satuan_id = s.id 
                              WHERE b.id = ?");
 $stmt_barang->execute([$id]);
 $barang = $stmt_barang->fetch();

if (!$barang) {
    header("Location: index.php");
    exit;
}

// Ambil riwayat log stok barang ini (diurutkan dari yang paling baru)
 $stmt_log = $pdo->prepare("SELECT ls.*, u.nama_lengkap 
                           FROM log_stok ls 
                           JOIN users u ON ls.user_id = u.id 
                           WHERE ls.barang_id = ? 
                           ORDER BY ls.created_at DESC");
 $stmt_log->execute([$id]);
 $logs = $stmt_log->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-y-auto p-6 bg-abbasy-bg">
    
    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="<?= $base_url ?>/barang/index.php" class="text-slate-400 hover:text-white text-sm transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Master Barang
        </a>
    </div>

    <!-- Info Barang Saat Ini -->
    <div class="bg-abbasy-card p-6 rounded-xl border border-slate-700 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($barang['nama_barang']) ?></h2>
                <p class="text-slate-400 text-sm mt-1">
                    <span class="font-mono bg-slate-700 px-2 py-0.5 rounded"><?= $barang['kode_sku'] ?></span> &bull; 
                    <?= $barang['nama_kategori'] ?>
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-slate-400">Stok Saat Ini</p>
                <p class="text-3xl font-bold text-white"><?= number_format($barang['stok']) ?> <span class="text-lg text-slate-400"><?= $barang['nama_satuan'] ?></span></p>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Kartu Stok -->
    <div class="bg-abbasy-card rounded-xl border border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-700">
            <h3 class="text-lg font-semibold text-white"><i class="fas fa-history mr-2 text-abbasy-blue"></i>Riwayat Pergerakan Stok</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-800/50 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Jenis Transaksi</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-center">Masuk (+)</th>
                        <th class="px-6 py-4 text-center">Keluar (-)</th>
                        <th class="px-6 py-4 text-center">Saldo Akhir</th>
                        <th class="px-6 py-4">Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $l): ?>
                            <tr class="hover:bg-slate-700/30 transition-colors">
                                <td class="px-6 py-4 text-slate-300">
                                    <span class="font-medium text-white"><?= date('d M Y', strtotime($l['created_at'])) ?></span><br>
                                    <span class="text-xs"><?= date('H:i', strtotime($l['created_at'])) ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($l['jenis_transaksi'] == 'Masuk'): ?>
                                        <span class="px-2.5 py-1 text-xs font-medium rounded-full border bg-green-500/10 text-green-400 border-green-500/30">Masuk</span>
                                    <?php elseif($l['jenis_transaksi'] == 'Keluar'): ?>
                                        <span class="px-2.5 py-1 text-xs font-medium rounded-full border bg-red-500/10 text-red-400 border-red-500/30">Keluar</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-xs font-medium rounded-full border bg-blue-500/10 text-blue-400 border-blue-500/30">Edit Manual</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-slate-400 max-w-xs"><?= htmlspecialchars($l['keterangan']) ?: '-' ?></td>
                                <td class="px-6 py-4 text-center font-semibold text-green-400">
                                    <?= ($l['jenis_transaksi'] == 'Masuk') ? '+' . number_format($l['qty']) : '-' ?>
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-red-400">
                                    <?= ($l['jenis_transaksi'] == 'Keluar') ? '-' . number_format($l['qty']) : '-' ?>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-white"><?= number_format($l['stok_sesudah']) ?></td>
                                <td class="px-6 py-4 text-slate-400"><?= htmlspecialchars($l['nama_lengkap']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                <i class="fas fa-clipboard-list text-4xl mb-3 block opacity-30"></i>
                                Belum ada riwayat pergerakan stok untuk barang ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>
<?php include '../../includes/footer.php'; ?>