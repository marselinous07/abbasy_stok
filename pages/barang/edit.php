<?php
// pages/barang/edit.php
require_once '../../includes/auth.php';
 $page_title = "Edit Data Barang";

// Ambil ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

 $id = $_GET['id'];

// Ambil data barang berdasarkan ID
 $stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
 $stmt->execute([$id]);
 $barang = $stmt->fetch();

// Jika barang tidak ditemukan di database
if (!$barang) {
    header("Location: index.php");
    exit;
}

// Ambil data kategori dan satuan untuk dropdown
 $kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();
 $satuan = $pdo->query("SELECT * FROM satuan ORDER BY nama_satuan ASC")->fetchAll();

 $error = '';

// Logika Update Data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_sku = trim($_POST['kode_sku']);
    $nama_barang = trim($_POST['nama_barang']);
    $kategori_id = $_POST['kategori_id'];
    $satuan_id = $_POST['satuan_id'];
    $harga_beli = str_replace('.', '', $_POST['harga_beli']);
    $harga_jual = str_replace('.', '', $_POST['harga_jual']);
    $stok_minimum = $_POST['stok_minimum'];

    try {
        $stmt = $pdo->prepare("UPDATE barang SET kode_sku=?, nama_barang=?, kategori_id=?, satuan_id=?, harga_beli=?, harga_jual=?, stok_minimum=? WHERE id=?");
        $stmt->execute([$kode_sku, $nama_barang, $kategori_id, $satuan_id, $harga_beli, $harga_jual, $stok_minimum, $id]);
        
        header("Location: index.php?msg=updated");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal mengupdate data! Kode SKU mungkin sudah digunakan barang lain.";
    }
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-y-auto p-6 bg-abbasy-bg flex justify-center items-start">
    
    <div class="w-full max-w-2xl bg-abbasy-card rounded-xl border border-slate-700 shadow-lg p-8">
        <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-yellow-500/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-edit text-yellow-500"></i>
            </div>
            Edit Barang: <?= htmlspecialchars($barang['nama_barang']) ?>
        </h2>

        <?php if (isset($error)): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Kode SKU -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Kode SKU</label>
                    <input type="text" name="kode_sku" required value="<?= htmlspecialchars($barang['kode_sku']) ?>"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                </div>
                <!-- Nama Barang -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nama Barang</label>
                    <input type="text" name="nama_barang" required value="<?= htmlspecialchars($barang['nama_barang']) ?>"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                </div>
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Kategori</label>
                    <select name="kategori_id" required class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($barang['kategori_id'] == $k['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Satuan -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Satuan</label>
                    <select name="satuan_id" required class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                        <?php foreach ($satuan as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= ($barang['satuan_id'] == $s['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['nama_satuan']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Harga Beli -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Harga Beli (Rp)</label>
                    <input type="text" name="harga_beli" id="harga_beli" required value="<?= number_format($barang['harga_beli'], 0, ',', '.') ?>"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" oninput="formatRupiah(this)">
                </div>
                <!-- Harga Jual -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Harga Jual (Rp)</label>
                    <input type="text" name="harga_jual" id="harga_jual" required value="<?= number_format($barang['harga_jual'], 0, ',', '.') ?>"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" oninput="formatRupiah(this)">
                </div>
            </div>

            <!-- Stok Minimum -->
            <div class="mt-5">
                <label class="block text-sm font-medium text-slate-300 mb-2">Stok Minimum (Batas Peringatan)</label>
                <input type="number" name="stok_minimum" required value="<?= $barang['stok_minimum'] ?>"
                    class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
            </div>

            <!-- Informasi Stok Saat Ini -->
            <div class="mt-5 p-3 bg-blue-500/10 border border-blue-500/30 rounded-lg text-sm text-blue-400 flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                <span>Stok barang saat ini: <b class="text-white"><?= $barang['stok'] ?></b>. Stok hanya dapat diubah melalui menu Barang Masuk / Barang Keluar.</span>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end gap-3 mt-8 border-t border-slate-700 pt-6">
                <a href="<?= $base_url ?>/barang/index.php" class="px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg transition-colors text-sm font-medium">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-abbasy-blue hover:bg-abbasy-blue-hover text-white rounded-lg transition-colors text-sm font-semibold shadow-lg shadow-blue-500/20">
                    Update Data
                </button>
            </div>
        </form>
    </div>

</main>
<?php include '../../includes/footer.php'; ?>

<!-- Script Format Rupiah -->
<script>
    function formatRupiah(input) {
        let value = input.value.replace(/[^,\d]/g, "").toString();
        let split = value.split(",");
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }
        rupiah = split.length > 1 ? rupiah + "," + split[1] : rupiah;
        input.value = rupiah ? rupiah : "";
    }
</script>