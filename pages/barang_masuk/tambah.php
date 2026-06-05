<?php
// pages/barang_masuk/tambah.php
require_once '../../includes/auth.php';
 $page_title = "Catat Barang Masuk";

// Ambil data untuk dropdown
 $barangs = $pdo->query("SELECT id, kode_sku, nama_barang, harga_beli FROM barang ORDER BY nama_barang ASC")->fetchAll();
 $suppliers = $pdo->query("SELECT id, nama_supplier FROM supplier ORDER BY nama_supplier ASC")->fetchAll();

 $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mulai Transaksi Database (Semua atau tidak sama sekali)
    $pdo->beginTransaction();
    try {
        $tanggal = $_POST['tanggal'];
        $no_ref = trim($_POST['no_referensi']);
        $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null;
        $user_id = $current_user['id'];
        
        $grand_total = 0;

        // 1. Simpan ke tabel Header (barang_masuk)
        $stmt_header = $pdo->prepare("INSERT INTO barang_masuk (tanggal, no_referensi, supplier_id, user_id) VALUES (?, ?, ?, ?)");
        $stmt_header->execute([$tanggal, $no_ref, $supplier_id, $user_id]);
        $id_masuk = $pdo->lastInsertId();

        // 2. Looping array detail barang
        $barang_ids = $_POST['barang_id'];
        $qtys = $_POST['qty'];
        $hargas = $_POST['harga_beli'];

        for ($i = 0; $i < count($barang_ids); $i++) {
            if (empty($barang_ids[$i]) || empty($qtys[$i])) continue; // Lewati baris kosong

            $id_b = $barang_ids[$i];
            $qty = intval($qtys[$i]);
            $harga = floatval($hargas[$i]);
            $subtotal = $qty * $harga;
            $grand_total += $subtotal;

            // Simpan ke tabel Detail (barang_masuk_detail)
            $stmt_det = $pdo->prepare("INSERT INTO barang_masuk_detail (barang_masuk_id, barang_id, qty, harga_beli, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt_det->execute([$id_masuk, $id_b, $qty, $harga, $subtotal]);

            // Update Stok Barang (Tambah)
            $pdo->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?")->execute([$qty, $id_b]);

            // Catat di Log Stok
            $stok_skrg = $pdo->prepare("SELECT stok FROM barang WHERE id = ?");
            $stok_skrg->execute([$id_b]);
            $stok_baru = $stok_skrg->fetchColumn();
            $stok_lama = $stok_baru - $qty;

            $pdo->prepare("INSERT INTO log_stok (barang_id, jenis_transaksi, qty, stok_sebelum, stok_sesudah, keterangan, user_id) VALUES (?, 'Masuk', ?, ?, ?, ?, ?)")
                ->execute([$id_b, $qty, $stok_lama, $stok_baru, 'Penerimaan No.Ref: ' . $no_ref, $user_id]);
        }

        // 3. Update Grand Total di Header
        $pdo->prepare("UPDATE barang_masuk SET total_nilai = ? WHERE id = ?")->execute([$grand_total, $id_masuk]);

        // Commit transaksi jika semua sukses
        $pdo->commit();
        header("Location: index.php?msg=success");
        exit;

    } catch (Exception $e) {
        // Batalkan semua query jika ada error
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
            <div class="w-10 h-10 bg-green-500/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-arrow-down text-green-500"></i>
            </div>
            Form Barang Masuk
        </h2>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <!-- Header Form -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8 p-5 bg-slate-800/50 rounded-lg border border-slate-700">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Tanggal Masuk</label>
                    <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" 
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">No. Referensi / Invoice</label>
                    <input type="text" name="no_referensi" 
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm" 
                        placeholder="INV-20231001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Supplier</label>
                    <select name="supplier_id" class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-abbasy-blue text-sm">
                        <option value="">-- Pilih Supplier (Opsional) --</option>
                        <?php foreach ($suppliers as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama_supplier']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <!-- Detail Form Dinamis -->
<div class="mb-4">
    <h3 class="text-md font-semibold text-white">Daftar Barang</h3>
</div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-800 text-slate-400 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-3 w-1/3">Nama Barang</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3">Harga Beli/Unit</th>
                            <th class="px-4 py-3">Subtotal</th>
                            <th class="px-4 py-3 w-10"></th>
                        </tr>
                    </thead>
                    <tbody id="item-rows" class="divide-y divide-slate-700">
                <!-- Baris akan ditambahkan via JS -->
            </tbody>
            <tfoot class="border-t border-slate-700">
    <tr>
        <td class="px-4 py-3">
            <button type="button" onclick="addRow()" class="text-sm text-abbasy-blue hover:text-blue-400 font-medium">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Baris
            </button>
        </td>
        <td colspan="4"></td> <!-- Kolom kosong untuk sisa 4 kolom kanan -->
    </tr>
</tfoot>
        </table>
            </div>

            <!-- Grand Total & Submit -->
            <div class="mt-6 border-t border-slate-700 pt-6 flex justify-between items-center">
                <div class="text-right">
                    <p class="text-sm text-slate-400">Grand Total</p>
                    <p id="grand-total-display" class="text-2xl font-bold text-white">Rp 0</p>
                    <input type="hidden" id="grand-total-val" name="grand_total" value="0">
                </div>
                <div class="flex gap-3">
                <a href="<?= $base_url ?>/barang_masuk/index.php" class="px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg transition-colors text-sm font-medium">Batal</a>
                    <button type="submit" class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors text-sm font-semibold shadow-lg shadow-green-500/20">
                        <i class="fas fa-save mr-2"></i>Simpan Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>

<!-- Script untuk Form Dinamis -->
<script>
    // Data barang dari PHP ke JS
    const itemsData = <?= json_encode($barangs) ?>;
    let rowCount = 0;

    function populateSelect(selectEl) {
        let optionsHtml = '<option value="">-- Pilih Barang --</option>';
        itemsData.forEach(item => {
            optionsHtml += `<option value="${item.id}" data-harga="${item.harga_beli}">${item.nama_barang} (${item.kode_sku})</option>`;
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
                <select name="barang_id[]" required onchange="setHarga(this)" class="w-full bg-slate-800 border border-slate-600 text-white rounded px-3 py-2 text-sm focus:outline-none focus:border-abbasy-blue item-select">
                </select>
            </td>
            <td class="px-4 py-2">
                <input type="number" name="qty[]" required min="1" value="1" oninput="calcSubtotal(this)" class="w-20 bg-slate-800 border border-slate-600 text-white rounded px-3 py-2 text-sm focus:outline-none focus:border-abbasy-blue text-center">
            </td>
            <td class="px-4 py-2">
                <input type="number" name="harga_beli[]" required min="0" step="any" oninput="calcSubtotal(this)" class="w-32 bg-slate-800 border border-slate-600 text-white rounded px-3 py-2 text-sm focus:outline-none focus:border-abbasy-blue text-right harga-input">
            </td>
            <td class="px-4 py-2">
                <span class="subtotal-display font-medium text-white">0</span>
            </td>
            <td class="px-4 py-2 text-center">
                <button type="button" onclick="removeRow('row-${rowCount}')" class="text-red-500 hover:text-red-400"><i class="fas fa-times-circle"></i></button>
            </td>
        `;
        tbody.appendChild(tr);
        
        // Isi dropdown baris baru
        const newSelect = tr.querySelector('.item-select');
        populateSelect(newSelect);
    }

    function setHarga(selectEl) {
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga') || 0;
        const row = selectEl.closest('tr');
        const hargaInput = row.querySelector('.harga-input');
        hargaInput.value = harga;
        calcSubtotal(hargaInput); // Hitung ulang subtotal
    }

    function calcSubtotal(inputEl) {
        const row = inputEl.closest('tr');
        const qty = parseInt(row.querySelector('input[name="qty[]"]').value) || 0;
        const harga = parseFloat(row.querySelector('input[name="harga_beli[]"]').value) || 0;
        const subtotal = qty * harga;
        
        row.querySelector('.subtotal-display').textContent = formatRupiah(subtotal);
        calcGrandTotal();
    }

    function calcGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('#item-rows tr').forEach(row => {
            const qty = parseInt(row.querySelector('input[name="qty[]"]').value) || 0;
            const harga = parseFloat(row.querySelector('input[name="harga_beli[]"]').value) || 0;
            grandTotal += (qty * harga);
        });
        document.getElementById('grand-total-display').textContent = `Rp ${formatRupiah(grandTotal)}`;
    }

    function removeRow(rowId) {
        const row = document.getElementById(rowId);
        row.remove();
        calcGrandTotal();
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    // Inisialisasi 1 baris pertama saat halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        addRow();
    });
</script>