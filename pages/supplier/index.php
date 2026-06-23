<?php
// pages/supplier/index.php
require_once '../../includes/auth.php';
 $page_title = "Data Supplier";

// Logika Tambah/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nama = trim($_POST['nama_supplier']);
    $kontak = trim($_POST['kontak_person']);
    $telp = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);

    if ($id) {
        // Edit
        $stmt = $pdo->prepare("UPDATE supplier SET nama_supplier=?, kontak_person=?, telepon=?, alamat=? WHERE id=?");
        $stmt->execute([$nama, $kontak, $telp, $alamat, $id]);
        header("Location: index.php?msg=updated");
        exit;
    } else {
        // Tambah
        $stmt = $pdo->prepare("INSERT INTO supplier (nama_supplier, kontak_person, telepon, alamat) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama, $kontak, $telp, $alamat]);
        header("Location: index.php?msg=added");
        exit;
    }
}

// Logika Hapus
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM supplier WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: index.php?msg=deleted");
    exit;
}

 $suppliers = $pdo->query("SELECT * FROM supplier ORDER BY nama_supplier ASC")->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'added'): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span class="text-sm">Supplier berhasil ditambahkan!</span>
            </div>
        <?php elseif ($_GET['msg'] == 'updated'): ?>
            <div class="bg-blue-500/10 border border-blue-500/50 text-blue-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3">
                <i class="fas fa-edit"></i>
                <span class="text-sm">Data supplier berhasil diperbarui!</span>
            </div>
        <?php elseif ($_GET['msg'] == 'deleted'): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3">
                <i class="fas fa-trash"></i>
                <span class="text-sm">Data supplier berhasil dihapus!</span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Form Tambah Cepat -->
    <div class="bg-abbasy-card p-6 rounded-xl border border-slate-700 mb-6">
        <h3 class="text-lg font-semibold text-white mb-4"><i class="fas fa-user-plus mr-2 text-abbasy-blue"></i>Tambah Supplier Baru</h3>
        <form action="" method="POST">
            <input type="hidden" name="id" id="edit_id">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="text" name="nama_supplier" id="edit_nama" required placeholder="Nama Supplier / Perusahaan" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                <input type="text" name="kontak_person" id="edit_kontak" placeholder="Nama CP (Opsional)" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                <input type="text" name="telepon" id="edit_telp" placeholder="No. Telepon / WA" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                <div class="flex gap-2">
                    <input type="text" name="alamat" id="edit_alamat" placeholder="Alamat" class="flex-1 bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                    <button type="submit" class="bg-abbasy-blue hover:bg-abbasy-blue-hover text-white px-4 rounded-lg text-sm font-semibold"><i class="fas fa-save"></i></button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
    <table class="w-full text-left text-sm min-w-[700px]">
            <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Nama Supplier</th>
                    <th class="px-6 py-4">Kontak Person</th>
                    <th class="px-6 py-4">Telepon</th>
                    <th class="px-6 py-4">Alamat</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php foreach ($suppliers as $s): ?>
                <tr class="hover:bg-slate-700/30 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-white"><?= htmlspecialchars($s['nama_supplier']) ?></td>
                    <td class="px-6 py-4 text-sm text-slate-300"><?= htmlspecialchars($s['kontak_person']) ?: '-' ?></td>
                    <td class="px-6 py-4 text-sm text-slate-300"><?= htmlspecialchars($s['telepon']) ?: '-' ?></td>
                    <td class="px-6 py-4 text-sm text-slate-400 max-w-xs truncate"><?= htmlspecialchars($s['alamat']) ?: '-' ?></td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="editSupplier(<?= htmlspecialchars(json_encode($s)) ?>)" class="text-abbasy-blue hover:text-blue-400 mx-1" title="Edit"><i class="fas fa-edit"></i></button>
                        <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Hapus supplier ini?')" class="text-red-500 hover:text-red-400 mx-1" title="Hapus"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include '../../includes/footer.php'; ?>

<script>
// Isi form dengan data supplier yang mau diedit
function editSupplier(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_nama').value = data.nama_supplier;
    document.getElementById('edit_kontak').value = data.kontak_person;
    document.getElementById('edit_telp').value = data.telepon;
    document.getElementById('edit_alamat').value = data.alamat;
    document.getElementById('edit_nama').focus();
}
</script>