<?php
// pages/laporan/stok.php
require_once '../../includes/auth.php';
 $page_title = "Laporan Stok Barang";

// Ambil data kategori untuk dropdown
 $kategoris = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();

// Query Dasar Stok
 $query = "SELECT b.*, k.nama_kategori, s.nama_satuan 
          FROM barang b 
          JOIN kategori k ON b.kategori_id = k.id 
          JOIN satuan s ON b.satuan_id = s.id";

 $active_filter = false;

// Cek apakah ada parameter kategori_id di URL (metode GET dari form)
if (isset($_GET['kategori_id']) && !empty($_GET['kategori_id'])) {
    $kid = intval($_GET['kategori_id']); // Ubah ke integer untuk keamanan
    $query .= " WHERE b.kategori_id = :kid"; // Tambah filter ke query
    $active_filter = true;
}

 $query .= " ORDER BY b.nama_barang ASC";

// Siapkan dan eksekusi query
 $stmt = $pdo->prepare($query);
if ($active_filter) {
    $stmt->bindParam(':kid', $kid, PDO::PARAM_INT);
}
 $stmt->execute();
 $barangs = $stmt->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-auto p-6 bg-abbasy-bg">
    
    <!-- Action Bar Filter & Cetak -->
    <div class="bg-abbasy-card p-4 rounded-xl border border-slate-700 mb-6 flex flex-col md:flex-row justify-between items-center gap-4 no-print">
        
        <!-- Form Filter -->
        <form action="" method="GET" class="flex gap-2 items-center">
            <select name="kategori_id" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-abbasy-blue">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategoris as $k): ?>
                    <!-- Tambahkan 'selected' agar dropdown mengingat pilihan user -->
                    <option value="<?= $k['id'] ?>" <?= (isset($_GET['kategori_id']) && $_GET['kategori_id'] == $k['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-abbasy-blue hover:bg-abbasy-blue-hover text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
            
            <!-- Tombol Reset Filter (Muncul jika sedang memfilter) -->
            <?php if ($active_filter): ?>
                <a href="stok.php" class="bg-red-500/10 text-red-400 border border-red-500/30 hover:bg-red-500/20 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-times mr-1"></i> Reset
                </a>
            <?php endif; ?>
        </form>

        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg transition-colors text-sm shadow-lg shadow-blue-500/20">
            <i class="fas fa-print mr-2"></i>Cetak Laporan
        </button>
    </div>

    <!-- Notifikasi Filter Aktif -->
    <?php if ($active_filter): 
        $nama_kat = $pdo->prepare("SELECT nama_kategori FROM kategori WHERE id = ?");
        $nama_kat->execute([$kid]);
        $kat_terpilih = $nama_kat->fetchColumn();
    ?>
        <div class="bg-blue-500/10 border border-blue-500/30 text-blue-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3 no-print">
            <i class="fas fa-info-circle"></i>
            <span>Menampilkan laporan untuk kategori: <b class="text-white"><?= htmlspecialchars($kat_terpilih) ?></b></span>
        </div>
    <?php endif; ?>

    <!-- Area Cetak -->
    <div id="print-area" class="bg-abbasy-card rounded-xl border border-slate-700 overflow-hidden p-6">
        <!-- Kop Surat (Muncul saat cetak) -->
        <div class="hidden print:block mb-6 border-b-2 border-black pb-4 text-center">
            <h1 class="text-2xl font-bold text-black">ABBASY DIGITAL PRINTING</h1>
            <p class="text-sm text-gray-700">Laporan Stok Barang Per Tanggal: <?= date('d F Y') ?></p>
        </div>

        <div class="overflow-x-auto">
    <table class="w-full text-left text-sm min-w-[900px]">
                <thead class="bg-slate-800 text-slate-400 uppercase text-xs tracking-wider print:bg-gray-200 print:text-black">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Kode SKU</th>
                        <th class="px-4 py-3">Nama Barang</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Stok Saat Ini</th>
                        <th class="px-4 py-3">Satuan</th>
                        <th class="px-4 py-3 text-right">Harga Beli</th>
                        <th class="px-4 py-3 text-right">Total Nilai</th>
                        <th class="px-4 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700 print:divide-gray-300">
                    <?php 
                    $no = 1; 
                    $total_nilai_keseluruhan = 0;
                    if (count($barangs) > 0):
                        foreach ($barangs as $b): 
                            $total_nilai = $b['stok'] * $b['harga_beli'];
                            $total_nilai_keseluruhan += $total_nilai;

                            if ($b['stok'] == 0) { $status = "Habis"; $cls = "bg-red-500/10 text-red-400 border-red-500/30 print:text-red-600 print:bg-transparent"; }
                            elseif ($b['stok'] <= $b['stok_minimum']) { $status = "Menipis"; $cls = "bg-yellow-500/10 text-yellow-400 border-yellow-500/30 print:text-yellow-600 print:bg-transparent"; }
                            else { $status = "Aman"; $cls = "bg-green-500/10 text-green-400 border-green-500/30 print:text-green-600 print:bg-transparent"; }
                    ?>
                    <tr class="hover:bg-slate-700/30 transition-colors print:hover:bg-transparent print:text-black">
                        <td class="px-4 py-3"><?= $no++ ?></td>
                        <td class="px-4 py-3 font-mono"><?= htmlspecialchars($b['kode_sku']) ?></td>
                        <td class="px-4 py-3 font-medium text-white print:text-black"><?= htmlspecialchars($b['nama_barang']) ?></td>
                        <td class="px-4 py-3 text-slate-400 print:text-gray-700"><?= htmlspecialchars($b['nama_kategori']) ?></td>
                        <td class="px-4 py-3 text-right font-bold text-white print:text-black"><?= number_format($b['stok']) ?></td>
                        <td class="px-4 py-3 text-slate-400 print:text-gray-700"><?= htmlspecialchars($b['nama_satuan']) ?></td>
                        <td class="px-4 py-3 text-right text-slate-300 print:text-gray-700">Rp <?= number_format($b['harga_beli'], 0, ',', '.') ?></td>
                        <td class="px-4 py-3 text-right font-semibold text-white print:text-black">Rp <?= number_format($total_nilai, 0, ',', '.') ?></td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full border <?= $cls ?>"><?= $status ?></span>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="9" class="px-4 py-10 text-center text-slate-500">Tidak ada barang ditemukan untuk filter ini.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-slate-800 font-bold text-white print:bg-gray-300 print:text-black">
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-right">TOTAL NILAI INVENTORIS :</td>
                        <td class="px-4 py-4 text-right text-lg">Rp <?= number_format($total_nilai_keseluruhan, 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</main>
<?php include '../../includes/footer.php'; ?>