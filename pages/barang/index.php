<?php
// pages/barang/index.php
require_once '../../includes/auth.php';
 $page_title = "Master Data Barang";

// Logika Hapus Barang
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM barang WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
        exit;
    } catch (PDOException $e) {
        // Jika error karena constraint (kode 23000 / 1451)
        header("Location: index.php?error=constraint");
        exit;
    }
}

// ... (kode query selanjutnya tetap sama)

// Query untuk mengambil data barang dengan join kategori dan satuan
 $query = "SELECT b.*, k.nama_kategori, s.nama_satuan 
          FROM barang b 
          JOIN kategori k ON b.kategori_id = k.id 
          JOIN satuan s ON b.satuan_id = s.id 
          ORDER BY b.id DESC";

// Logika Pencarian
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';
    $query = "SELECT b.*, k.nama_kategori, s.nama_satuan 
              FROM barang b 
              JOIN kategori k ON b.kategori_id = k.id 
              JOIN satuan s ON b.satuan_id = s.id 
              WHERE b.nama_barang LIKE ? OR b.kode_sku LIKE ? OR k.nama_kategori LIKE ?
              ORDER BY b.id DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$search, $search, $search]);
} else {
    $stmt = $pdo->query($query);
}
 $barangs = $stmt->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-auto p-6 bg-abbasy-bg">
    
   <!-- Notifikasi Sukses Hapus -->
        <!-- Notifikasi Standar -->
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-4 flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm">Data barang berhasil disimpan!</span>
        </div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
        <div class="bg-blue-500/10 border border-blue-500/50 text-blue-400 px-4 py-3 rounded-lg mb-4 flex items-center gap-3">
            <i class="fas fa-edit"></i>
            <span class="text-sm">Data barang berhasil diperbarui!</span>
        </div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4 flex items-center gap-3">
            <i class="fas fa-trash"></i>
            <span class="text-sm">Data barang berhasil dihapus!</span>
        </div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] == 'constraint'): ?>
        <div class="bg-yellow-500/10 border border-yellow-500/50 text-yellow-400 px-4 py-3 rounded-lg mb-4 flex items-center gap-3">
            <i class="fas fa-exclamation-triangle"></i>
            <span class="text-sm"><b>Gagal Menghapus!</b> Barang ini sudah memiliki riwayat transaksi dan tidak bisa dihapus.</span>
        </div>
    <?php endif; ?>

<!-- TAMBAHKAN NOTIFIKASI INI: Error Constraint -->
<?php if (isset($_GET['error']) && $_GET['error'] == 'constraint'): ?>
    <div class="bg-yellow-500/10 border border-yellow-500/50 text-yellow-400 px-4 py-3 rounded-lg mb-4 flex items-center gap-3">
        <i class="fas fa-exclamation-triangle"></i>
        <span class="text-sm"><b>Gagal Menghapus!</b> Barang ini sudah memiliki riwayat transaksi (Barang Masuk/Keluar). Data transaksi tidak boleh rusak.</span>
    </div>
<?php endif; ?>

    <!-- Action Bar -->
    <div class="bg-abbasy-card p-4 rounded-xl border border-slate-700 mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <form action="" method="GET" class="flex-1 w-full md:w-auto">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-slate-500"></i>
                </div>
                <input type="text" name="search" 
                    class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg pl-10 pr-4 py-2.5 focus:outline-none focus:border-abbasy-blue focus:ring-1 focus:ring-abbasy-blue transition-colors text-sm"
                    placeholder="Cari nama barang, SKU, atau kategori..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            </div>
        </form>
        <a href="tambah.php" class="w-full md:w-auto bg-abbasy-blue hover:bg-abbasy-blue-hover text-white font-semibold py-2.5 px-5 rounded-lg transition-colors text-sm text-center shadow-lg shadow-blue-500/20">
            <i class="fas fa-plus mr-2"></i>Tambah Barang
        </a>
    </div>

    <!-- Tabel Data -->
    <div class="bg-abbasy-card rounded-xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[800px]">
                <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Kode SKU</th>
                        <th class="px-6 py-4">Nama Barang</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Satuan</th>
                        <th class="px-6 py-4">Harga Beli</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php if (count($barangs) > 0): ?>
                        <?php foreach ($barangs as $b): 
                            // Logika Status Stok
                            if ($b['stok'] == 0) {
                                $status_text = "Habis";
                                $status_class = "bg-red-500/10 text-red-400 border-red-500/30";
                            } elseif ($b['stok'] <= $b['stok_minimum']) {
                                $status_text = "Menipis";
                                $status_class = "bg-yellow-500/10 text-yellow-400 border-yellow-500/30";
                            } else {
                                $status_text = "Aman";
                                $status_class = "bg-green-500/10 text-green-400 border-green-500/30";
                            }
                        ?>
                        <tr class="hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4 text-sm font-mono text-slate-300"><?= htmlspecialchars($b['kode_sku']) ?></td>
                            <td class="px-6 py-4 text-sm font-medium text-white"><?= htmlspecialchars($b['nama_barang']) ?></td>
                            <td class="px-6 py-4 text-sm text-slate-400"><?= htmlspecialchars($b['nama_kategori']) ?></td>
                            <td class="px-6 py-4 text-sm font-semibold text-white"><?= number_format($b['stok']) ?></td>
                            <td class="px-6 py-4 text-sm text-slate-400"><?= htmlspecialchars($b['nama_satuan']) ?></td>
                            <td class="px-6 py-4 text-sm text-slate-300">Rp <?= number_format($b['harga_beli'], 0, ',', '.') ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full border <?= $status_class ?>">
                                    <?= $status_text ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?= $base_url ?>/barang/kartu_stok.php?id=<?= $b['id'] ?>" class="text-slate-400 hover:text-abbasy-blue mx-1.5" title="Kartu Stok / Riwayat"><i class="fas fa-history"></i></a>
                                <a href="<?= $base_url ?>/barang/edit.php?id=<?= $b['id'] ?>" class="text-abbasy-blue hover:text-blue-400 mx-1.5" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $b['id'] ?>" onclick="return confirm('Yakin ingin menghapus barang ini?')" class="text-red-500 hover:text-red-400 mx-1.5" title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-slate-500">
                                <i class="fas fa-box-open text-4xl mb-3 block"></i>
                                Barang tidak ditemukan atau data masih kosong.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>
<?php include '../../includes/footer.php'; ?>