<?php
// pages/barang_keluar/get_detail_keluar.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    echo "<p class='text-red-400'>ID Transaksi tidak valid.</p>";
    exit;
}

 $id = intval($_GET['id']);

// Ambil info header
 $stmt_head = $pdo->prepare("SELECT bk.*, u.nama_lengkap FROM barang_keluar bk JOIN users u ON bk.user_id = u.id WHERE bk.id = ?");
 $stmt_head->execute([$id]);
 $header = $stmt_head->fetch();

// Ambil detail barangnya
 $stmt_det = $pdo->prepare("SELECT bkd.*, b.nama_barang, b.kode_sku, s.nama_satuan 
                           FROM barang_keluar_detail bkd 
                           JOIN barang b ON bkd.barang_id = b.id 
                           JOIN satuan s ON b.satuan_id = s.id 
                           WHERE bkd.barang_keluar_id = ?");
 $stmt_det->execute([$id]);
 $details = $stmt_det->fetchAll();
?>

<div class="mb-4 grid grid-cols-2 gap-4 text-sm">
    <div>
        <p class="text-slate-400">No. Job Order</p>
        <p class="text-white font-semibold"><?= htmlspecialchars($header['no_job_order']) ?: '-' ?></p>
    </div>
    <div>
        <p class="text-slate-400">Pemohon</p>
        <p class="text-white font-semibold"><?= htmlspecialchars($header['pemohon']) ?></p>
    </div>
    <div>
        <p class="text-slate-400">Tanggal Keluar</p>
        <p class="text-white font-semibold"><?= date('d M Y', strtotime($header['tanggal'])) ?></p>
    </div>
    <div>
        <p class="text-slate-400">Dicatat Oleh</p>
        <p class="text-white font-semibold"><?= htmlspecialchars($header['nama_lengkap']) ?></p>
    </div>
</div>

<table class="w-full text-left text-sm border-t border-slate-700">
    <thead class="text-slate-400 uppercase text-xs tracking-wider">
        <tr>
            <th class="px-4 py-3">Kode SKU</th>
            <th class="px-4 py-3">Nama Barang</th>
            <th class="px-4 py-3 text-center">Qty Keluar</th>
            <th class="px-4 py-3">Keterangan</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-700">
        <?php foreach ($details as $d): ?>
        <tr class="hover:bg-slate-700/30">
            <td class="px-4 py-3 font-mono text-slate-300"><?= $d['kode_sku'] ?></td>
            <td class="px-4 py-3 text-white font-medium"><?= $d['nama_barang'] ?></td>
            <td class="px-4 py-3 text-center text-white font-bold"><?= number_format($d['qty']) ?> <?= $d['nama_satuan'] ?></td>
            <td class="px-4 py-3 text-slate-400"><?= htmlspecialchars($d['keterangan']) ?: '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>