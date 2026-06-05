<?php
// pages/barang_keluar/tambah.php
require_once '../../includes/auth.php';
 $page_title = "Catat Barang Keluar";

// Ambil barang yang stoknya ADA (> 0)
 $barangs = $pdo->query("SELECT b.id, b.kode_sku, b.nama_barang, b.stok, s.nama_satuan 
                        FROM barang b 
                        JOIN satuan s ON b.satuan_id = s.id 
                        WHERE b.stok > 0 
                        ORDER BY b.nama_barang ASC")->fetchAll();

 $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo->beginTransaction();
    try {
        $tanggal = $_POST['tanggal'];
        $no_job = trim($_POST['no_job_order']);
        $pemohon = trim($_POST['pemohon']);
        $user_id = $current_user['id'];

        // Simpan Header
        $stmt_header = $pdo->prepare("INSERT INTO barang_keluar (tanggal, no_job_order, pemohon, user_id) VALUES (?, ?, ?, ?)");
        $stmt_header->execute([$tanggal, $no_job, $pemohon, $user_id]);
        $id_keluar = $pdo->lastInsertId();

        // Looping Detail
        $barang_ids = $_POST['barang_id'];
        $qtys = $_POST['qty'];
        $keterangans = $_POST['keterangan'];

        for ($i = 0; $i < count($barang_ids); $i++) {
            if (empty($barang_ids[$i]) || empty($qtys[$i])) continue;

            $id_b = $barang_ids[$i];
            $qty = intval($qtys[$i]);
            $ket = $keterangans[$i];

            // Cek Stok Saat Ini (PENTING untuk menghindari minus)
            $stmt_cek = $pdo->prepare("SELECT stok FROM barang WHERE id = ? FOR UPDATE");
            $stmt_cek->execute([$id_b]);
            $stok_db = $stmt_cek->fetchColumn();

            if ($qty > $stok_db) {
                throw new Exception("Stok tidak mencukupi untuk barang ID $id_b. Sisa stok: $stok_db, Diminta: $qty");
            }

            // Simpan Detail
            $stmt_det = $pdo->prepare("INSERT INTO barang_keluar_detail (barang_keluar_id, barang_id, qty, keterangan) VALUES (?, ?, ?, ?)");
            $stmt_det->execute([$id_keluar, $id_b, $qty, $ket]);

            // Update Stok (Kurangi)
            $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id = ?")->execute([$qty, $id_b]);

            // Catat di Log Stok
            $stok_lama = $stok_db;
            $stok_baru = $stok_db - $qty;

            $pdo->prepare("INSERT INTO log_stok (barang_id, jenis_transaksi, qty, stok_sebelum, stok_sesudah, keterangan, user_id) VALUES (?, 'Keluar', ?, ?, ?, ?, ?)")
                ->execute([$id_b, $qty, $stok_lama, $stok_baru, 'Pemakaian Job: ' . $no_job, $user_id]);
        }

        $pdo->commit();
        header("Location: index.php?msg=success");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Gagal menyimpan transaksi: " . $e->getMessage();
    }
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-auto p-6 bg-abbasy-bg">
    
    <div class="w-full max-w-5xl mx-auto bg-abbasy-card rounded-xl border border-slate-700 shadow-lg p-8">
        <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-orange-500/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-arrow-up text-orange-500"></i>
            </div>
            Form Barang Keluar (Pemakaian)
        </h2>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <!-- Header Form -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8 p-5 bg-slate-800/50 rounded-lg border border-slate-700">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Tanggal Keluar</label>
                    <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" 
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">No. Job Order</label>
                    <input type="text" name="no_job_order" required
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                        placeholder="JO-20231001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Pemohon / Divisi</label>
                    <input type="text" name="pemohon" required
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                        placeholder="Produksi / Pak Budi">
                </div>
            </div>

            <!-- Detail Form Dinamis -->
            <!-- Detail Form Dinamis -->
<div class="mb-4">
    <h3 class="text-md font-semibold text-white">Daftar Barang Keluar</h3>
</div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-800 text-slate-400 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-3 w-2/5">Nama Barang (Sisa Stok)</th>
                            <th class="px-4 py-3">Qty Keluar</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3 w-10"></th>
                        </tr>
                    </thead>
                    <tbody id="item-rows" class="divide-y divide-slate-700">
                <!-- Baris JS -->
                <tfoot class="border-t border-slate-700">
    <tr>
        <td class="px-4 py-3">
            <button type="button" onclick="addRow()" class="text-sm text-orange-500 hover:text-orange-400 font-medium">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Baris
            </button>
        </td>
        <td colspan="3"></td> <!-- Kolom kosong untuk sisa kolom kanan -->
    </tr>
</tfoot>
                </table>
            </div>

            <!-- Submit -->
            <div class="mt-6 border-t border-slate-700 pt-6 flex justify-end gap-3">
            <a href="<?= $base_url ?>/barang_keluar/index.php" class="px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg transition-colors text-sm font-medium">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg transition-colors text-sm font-semibold shadow-lg shadow-orange-500/20">
                    <i class="fas fa-save mr-2"></i>Simpan Pemakaian
                </button>
            </div>
        </form>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>

<!-- Script Form Dinamis Barang Keluar -->
<script>
    const itemsData = <?= json_encode($barangs) ?>;
    let rowCount = 0;

    function populateSelect(selectEl) {
        let optionsHtml = '<option value="">-- Pilih Barang --</option>';
        itemsData.forEach(item => {
            optionsHtml += `<option value="${item.id}" data-stok="${item.stok}">${item.nama_barang} (Sisa: ${item.stok} ${item.nama_satuan})</option>`;
        });
        selectEl.innerHTML = optionsHtml;
    }

    function addRow() {
        rowCount++;
        const tbody = document.getElementById('item-rows');
        const tr = document.createElement('tr');
        tr.id = `row-${rowCount}`;
        tr.className = "hover:bg-slate-700/30";
        
        tr.innerHTML = `
            <td class="px-4 py-2">
                <select name="barang_id[]" required onchange="setMaxQty(this)" class="w-full bg-slate-800 border border-slate-600 text-white rounded px-3 py-2 text-sm focus:outline-none focus:border-abbasy-blue item-select">
                </select>
            </td>
            <td class="px-4 py-2">
                <input type="number" name="qty[]" required min="1" oninput="validateQty(this)" class="w-24 bg-slate-800 border border-slate-600 text-white rounded px-3 py-2 text-sm focus:outline-none focus:border-abbasy-blue text-center qty-input">
            </td>
            <td class="px-4 py-2">
                <input type="text" name="keterangan[]" placeholder="Opsional" class="w-full bg-slate-800 border border-slate-600 text-white rounded px-3 py-2 text-sm focus:outline-none focus:border-abbasy-blue">
            </td>
            <td class="px-4 py-2 text-center">
                <button type="button" onclick="removeRow('row-${rowCount}')" class="text-red-500 hover:text-red-400"><i class="fas fa-times-circle"></i></button>
            </td>
        `;
        tbody.appendChild(tr);
        populateSelect(tr.querySelector('.item-select'));
    }

    function setMaxQty(selectEl) {
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const stok = selectedOption.getAttribute('data-stok') || 1;
        const row = selectEl.closest('tr');
        const qtyInput = row.querySelector('.qty-input');
        qtyInput.max = stok;
        qtyInput.value = 1; // Reset qty ke 1 saat ganti barang
    }

    function validateQty(inputEl) {
        const max = parseInt(inputEl.max);
        const val = parseInt(inputEl.value);
        if (val > max) {
            inputEl.value = max;
            alert(`Stok tidak mencukupi! Maksimal pengeluaran: ${max}`);
        }
    }

    function removeRow(rowId) {
        document.getElementById(rowId).remove();
    }

    // Inisialisasi 1 baris pertama
    document.addEventListener('DOMContentLoaded', () => {
        addRow();
    });
</script>