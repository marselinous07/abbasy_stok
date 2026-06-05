<?php
// pages/barang_masuk/index.php
require_once '../../includes/auth.php';
 $page_title = "Data Barang Masuk";

// ================= LOGIKA PAGINATION =================
 $limit = 10; // Jumlah data per halaman
 $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
 $page = max($page, 1); // Pastikan halaman minimal 1
 $offset = ($page - 1) * $limit;

// Hitung total data di tabel
 $total_stmt = $pdo->query("SELECT COUNT(*) FROM barang_masuk");
 $total_records = $total_stmt->fetchColumn();
 $total_pages = ceil($total_records / $limit);
// ====================================================

// Query dengan LIMIT dan OFFSET
 $stmt = $pdo->prepare("SELECT bm.*, s.nama_supplier, u.nama_lengkap as nama_user,
                        (SELECT COUNT(*) FROM barang_masuk_detail WHERE barang_masuk_id = bm.id) as total_jenis,
                        (SELECT COALESCE(SUM(qty), 0) FROM barang_masuk_detail WHERE barang_masuk_id = bm.id) as total_qty
                     FROM barang_masuk bm 
                     LEFT JOIN supplier s ON bm.supplier_id = s.id 
                     JOIN users u ON bm.user_id = u.id 
                     ORDER BY bm.id DESC
                     LIMIT :limit OFFSET :offset");
 $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
 $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
 $stmt->execute();
 $transaksi = $stmt->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-auto p-6 bg-abbasy-bg">
    
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-4 flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm">Transaksi barang masuk berhasil disimpan & stok diperbarui!</span>
        </div>
    <?php endif; ?>

    <!-- Action Bar -->
    <div class="bg-abbasy-card p-4 rounded-xl border border-slate-700 mb-6 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-white">Riwayat Barang Masuk</h2>
        <a href="tambah.php" class="bg-abbasy-blue hover:bg-abbasy-blue-hover text-white font-semibold py-2.5 px-5 rounded-lg transition-colors text-sm shadow-lg shadow-blue-500/20">
            <i class="fas fa-plus mr-2"></i>Catat Barang Masuk
        </a>
    </div>

    <!-- Tabel Data -->
    <div class="bg-abbasy-card rounded-xl border border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full text-left text-sm min-w-[800px]">
                <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Tgl Transaksi</th>
                        <th class="px-6 py-4">No. Referensi</th>
                        <th class="px-6 py-4">Supplier</th>
                        <th class="px-6 py-4 text-center">Total Jenis</th>
                        <th class="px-6 py-4 text-center">Total Qty</th>
                        <th class="px-6 py-4 text-right">Total Nilai (Rp)</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php if (count($transaksi) > 0): ?>
                        <?php foreach ($transaksi as $t): ?>
                        <tr class="hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4 text-sm text-white"><?= date('d M Y', strtotime($t['tanggal'])) ?></td>
                            <td class="px-6 py-4 text-sm font-mono text-slate-300"><?= htmlspecialchars($t['no_referensi']) ?: '-' ?></td>
                            <td class="px-6 py-4 text-sm text-slate-300"><?= htmlspecialchars($t['nama_supplier']) ?: 'Umum' ?></td>
                            <td class="px-6 py-4 text-sm text-white text-center font-semibold"><?= $t['total_jenis'] ?> Jenis</td>
                            <td class="px-6 py-4 text-sm text-white text-center font-semibold"><?= number_format($t['total_qty']) ?></td>
                            <td class="px-6 py-4 text-sm font-semibold text-white text-right">Rp <?= number_format($t['total_nilai'], 0, ',', '.') ?></td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="showDetail(<?= $t['id'] ?>)" class="text-slate-400 hover:text-abbasy-blue transition-colors" title="Lihat Detail"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                <i class="fas fa-arrow-down text-4xl mb-3 block opacity-30"></i>
                                Belum ada data barang masuk.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- NAVIGASI PAGINATION -->
        <?php if ($total_pages > 1): ?>
        <div class="flex flex-col md:flex-row justify-between items-center p-4 border-t border-slate-700 gap-4">
            <div class="text-sm text-slate-400">
                Menampilkan <?= $offset + 1 ?> - <?= min($offset + $limit, $total_records) ?> dari total <?= $total_records ?> transaksi
            </div>
            <div class="flex gap-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg text-xs font-medium transition-colors">
                        <i class="fas fa-chevron-left mr-1"></i> Prev
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="px-3 py-2 <?= $i == $page ? 'bg-abbasy-blue shadow-lg shadow-blue-500/20' : 'bg-slate-700 hover:bg-slate-600' ?> text-white rounded-lg text-xs font-medium transition-colors">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?>" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg text-xs font-medium transition-colors">
                        Next <i class="fas fa-chevron-right ml-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</main>

<!-- Modal Popup untuk Detail Barang Masuk -->
<div id="detailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/70 backdrop-blur-sm">
    <div class="bg-abbasy-card border border-slate-700 rounded-xl shadow-2xl w-full max-w-3xl mx-4 overflow-hidden">
        <div class="flex justify-between items-center p-5 border-b border-slate-700">
            <h3 class="text-lg font-bold text-white"><i class="fas fa-list-ul mr-2 text-abbasy-blue"></i>Detail Barang Masuk</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <div id="detailContent" class="p-6">
            <div class="text-center text-slate-400 py-8"><i class="fas fa-spinner fa-spin text-2xl"></i></div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script>
function showDetail(id) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('detailContent');
    
    modal.classList.remove('hidden');
    content.innerHTML = '<div class="text-center text-slate-400 py-8"><i class="fas fa-spinner fa-spin text-2xl"></i></div>';

    fetch(`get_detail_masuk.php?id=${id}`)
        .then(response => response.text())
        .then(html => {
            content.innerHTML = html;
        })
        .catch(error => {
            content.innerHTML = '<div class="text-red-400 text-center py-8">Gagal memuat data.</div>';
        });
}

function closeModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

window.onclick = function(event) {
    const modal = document.getElementById('detailModal');
    if (event.target == modal) {
        modal.classList.add('hidden');
    }
}
</script>