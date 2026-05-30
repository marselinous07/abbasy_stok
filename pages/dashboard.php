<?php
// pages/dashboard.php
require_once '../includes/auth.php'; // Tambahkan ../

 $page_title = "Dashboard";

// ... (kode query statistik tetap sama, singkat di sini) ...
 $total_barang = $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
 $current_month = date('m');
 $current_year = date('Y');
 $masuk_bulan_ini = $pdo->query("SELECT COALESCE(SUM(qty), 0) FROM barang_masuk_detail bmd JOIN barang_masuk bm ON bmd.barang_masuk_id = bm.id WHERE MONTH(bm.tanggal) = '$current_month' AND YEAR(bm.tanggal) = '$current_year'")->fetchColumn();
 $keluar_bulan_ini = $pdo->query("SELECT COALESCE(SUM(qty), 0) FROM barang_keluar_detail bkd JOIN barang_keluar bk ON bkd.barang_keluar_id = bk.id WHERE MONTH(bk.tanggal) = '$current_month' AND YEAR(bk.tanggal) = '$current_year'")->fetchColumn();
 $stok_menipis = $pdo->query("SELECT COUNT(*) FROM barang WHERE stok <= stok_minimum")->fetchColumn();
 
 // Data untuk Grafik 6 Bulan Terakhir
 $chart_labels = [];
 $chart_masuk = [];
 $chart_keluar = [];

for ($i = 5; $i >= 0; $i--) {
    // Hitung bulan dan tahun
    $month = date('m', strtotime("-$i months"));
    $year = date('Y', strtotime("-$i months"));
    
    // Label Bulan (Contoh: Nov 2023)
    $chart_labels[] = date('M Y', strtotime("-$i months"));

    // Query Total Barang Masuk Bulan Tersebut
    $stmt_m = $pdo->prepare("SELECT COALESCE(SUM(qty), 0) FROM barang_masuk_detail bmd JOIN barang_masuk bm ON bmd.barang_masuk_id = bm.id WHERE MONTH(bm.tanggal) = ? AND YEAR(bm.tanggal) = ?");
    $stmt_m->execute([$month, $year]);
    $chart_masuk[] = $stmt_m->fetchColumn();

    // Query Total Barang Keluar Bulan Tersebut
    $stmt_k = $pdo->prepare("SELECT COALESCE(SUM(qty), 0) FROM barang_keluar_detail bkd JOIN barang_keluar bk ON bkd.barang_keluar_id = bk.id WHERE MONTH(bk.tanggal) = ? AND YEAR(bk.tanggal) = ?");
    $stmt_k->execute([$month, $year]);
    $chart_keluar[] = $stmt_k->fetchColumn();
}

 $stmt_warning = $pdo->query("SELECT b.nama_barang, k.nama_kategori, b.stok, b.stok_minimum, s.nama_satuan 
                             FROM barang b 
                             JOIN kategori k ON b.kategori_id = k.id 
                             JOIN satuan s ON b.satuan_id = s.id 
                             WHERE b.stok <= b.stok_minimum 
                             ORDER BY b.stok ASC 
                             LIMIT 5");
 $warning_items = $stmt_warning->fetchAll();
?>

<?php include '../includes/header.php'; ?>     <!-- Tambahkan ../ -->
<?php include '../includes/sidebar.php'; ?>    <!-- Tambahkan ../ -->

<div class="flex-1 flex flex-col overflow-hidden">
    
<?php include '../includes/topbar.php'; ?>     <!-- Tambahkan ../ -->

    <main class="flex-1 overflow-y-auto p-6 bg-abbasy-bg">
        
        <!-- Baris Kartu Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Barang -->
            <div class="bg-abbasy-card p-5 rounded-xl border border-slate-700 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400 font-medium">Total Jenis Barang</p>
                        <h3 class="text-2xl font-bold text-white mt-1"><?= $total_barang ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box text-abbasy-blue text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Masuk Bulan Ini -->
            <div class="bg-abbasy-card p-5 rounded-xl border border-slate-700 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400 font-medium">Barang Masuk (Bulan Ini)</p>
                        <h3 class="text-2xl font-bold text-white mt-1"><?= number_format($masuk_bulan_ini) ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-green-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Keluar Bulan Ini -->
            <div class="bg-abbasy-card p-5 rounded-xl border border-slate-700 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400 font-medium">Barang Keluar (Bulan Ini)</p>
                        <h3 class="text-2xl font-bold text-white mt-1"><?= number_format($keluar_bulan_ini) ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-up text-orange-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Stok Menipis -->
            <div class="bg-abbasy-card p-5 rounded-xl border border-slate-700 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400 font-medium">Peringatan Stok</p>
                        <h3 class="text-2xl font-bold text-white mt-1"><?= $stok_menipis ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-red-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Kedua: Grafik & Tabel Peringatan -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-abbasy-card p-6 rounded-xl border border-slate-700 shadow-lg">
                <h2 class="text-lg font-semibold text-white mb-4">Tren Stok Barang (6 Bulan Terakhir)</h2>
                <div class="relative h-64">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>

            <div class="bg-abbasy-card p-6 rounded-xl border border-slate-700 shadow-lg">
                <h2 class="text-lg font-semibold text-white mb-4">Stok Menipis</h2>
                <?php if (count($warning_items) > 0): ?>
                    <div class="space-y-3">
                        <?php foreach ($warning_items as $item): 
                            $is_out = $item['stok'] == 0;
                            $bg_color = $is_out ? 'bg-red-500/10 border-red-500/30' : 'bg-yellow-500/10 border-yellow-500/30';
                            $text_color = $is_out ? 'text-red-400' : 'text-yellow-400';
                        ?>
                            <div class="p-3 rounded-lg border <?= $bg_color ?> flex justify-between items-center">
                                <div>
                                    <p class="text-sm font-medium text-white"><?= htmlspecialchars($item['nama_barang']) ?></p>
                                    <p class="text-xs text-slate-400"><?= htmlspecialchars($item['nama_kategori']) ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold <?= $text_color ?>"><?= $item['stok'] ?> <?= $item['nama_satuan'] ?></p>
                                    <p class="text-xs text-slate-500">Min: <?= $item['stok_minimum'] ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center h-48 text-slate-500">
                        <i class="fas fa-check-circle text-3xl mb-2 text-green-500"></i>
                        <p>Semua stok aman!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>

<?php include '../includes/footer.php'; ?>     <!-- Tambahkan ../ -->