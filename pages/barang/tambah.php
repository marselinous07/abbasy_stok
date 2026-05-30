<?php
// pages/barang/tambah.php
require_once '../../includes/auth.php';
 $page_title = "Tambah Barang Baru";

// Ambil data kategori dan satuan untuk dropdown
 $kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();
 $satuan = $pdo->query("SELECT * FROM satuan ORDER BY nama_satuan ASC")->fetchAll();

// Logika Simpan Data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_sku = trim($_POST['kode_sku']);
    $nama_barang = trim($_POST['nama_barang']);
    $kategori_id = $_POST['kategori_id'];
    $satuan_id = $_POST['satuan_id'];
    $harga_beli = str_replace('.', '', $_POST['harga_beli']); // Hapus titik dari format rupiah
    $harga_jual = str_replace('.', '', $_POST['harga_jual']);
    $stok_minimum = $_POST['stok_minimum'];

    try {
        $stmt = $pdo->prepare("INSERT INTO barang (kode_sku, nama_barang, kategori_id, satuan_id, harga_beli, harga_jual, stok_minimum) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kode_sku, $nama_barang, $kategori_id, $satuan_id, $harga_beli, $harga_jual, $stok_minimum]);
        
        header("Location: index.php?msg=success");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal menyimpan data! Kode SKU mungkin sudah digunakan.";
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
            <div class="w-10 h-10 bg-abbasy-blue/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-box text-abbasy-blue"></i>
            </div>
            Formulir Barang Baru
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
                    <input type="text" name="kode_sku" required 
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                        placeholder="Contoh: KRT-A4-001">
                </div>
                <!-- Nama Barang -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nama Barang</label>
                    <input type="text" name="nama_barang" required 
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                        placeholder="Contoh: Kertas Art Paper A4 150gr">
                </div>
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Kategori</label>
                    <select name="kategori_id" required class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                        <option value="" disabled selected>Pilih Kategori</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Satuan -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Satuan</label>
                    <select name="satuan_id" required class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                        <option value="" disabled selected>Pilih Satuan</option>
                        <?php foreach ($satuan as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama_satuan']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Harga Beli -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Harga Beli (Rp)</label>
                    <input type="text" name="harga_beli" id="harga_beli" required 
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                        placeholder="0" oninput="formatRupiah(this)">
                </div>
                <!-- Harga Jual -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Harga Jual (Rp)</label>
                    <input type="text" name="harga_jual" id="harga_jual" required 
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                        placeholder="0" oninput="formatRupiah(this)">
                </div>
            </div>

            <!-- Stok Minimum (Full width) -->
            <div class="mt-5">
                <label class="block text-sm font-medium text-slate-300 mb-2">Stok Minimum (Batas Peringatan)</label>
                <input type="number" name="stok_minimum" required 
                    class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                    placeholder="Contoh: 10">
            </div>

            <p class="text-xs text-slate-500 mt-4"><i class="fas fa-info-circle mr-1"></i> Stok awal akan otomatis 0. Silahkan lakukan transaksi "Barang Masuk" setelah barang ditambahkan.</p>

            <!-- Tombol Aksi -->
            <div class="flex justify-end gap-3 mt-8 border-t border-slate-700 pt-6">
            <a href="<?= $base_url ?>/barang/index.php" class="px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg transition-colors text-sm font-medium">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-abbasy-blue hover:bg-abbasy-blue-hover text-white rounded-lg transition-colors text-sm font-semibold shadow-lg shadow-blue-500/20">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

</main>
<?php include '../../includes/footer.php'; ?>

<!-- Script Format Rupiah Otomatis -->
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