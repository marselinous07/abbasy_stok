<?php
// pages/barang_masuk/get_detail_masuk.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    echo "<p class='text-red-400'>ID Transaksi tidak valid.</p>";
    exit;
}

 $id = intval($_GET['id']);

// Ambil info header
 $stmt_head = $pdo->prepare("SELECT bm.*, s.nama_supplier, u.nama_lengkap 
                            FROM barang_masuk bm 
                            LEFT JOIN supplier s ON bm.supplier_id = s.id 
                            JOIN users u ON bm.user_id = u.id 
                            WHERE bm.id = ?");
 $stmt_head->execute([$id]);
 $header = $stmt_head->fetch();

// Ambil detail barangnya
 $stmt_det = $pdo->prepare("SELECT bmd.*, b.nama_barang, b.kode_sku, s.nama_satuan 
                           FROM barang_masuk_detail bmd 
                           JOIN barang b ON bmd.barang_id = b.id 
                           JOIN satuan s ON b.satuan_id = s.id 
                           WHERE bmd.barang_masuk_id = ?");
 $stmt_det->execute([$id]);
 $details = $stmt_det->fetchAll();
?>

<div class="mb-4 grid grid-cols-2 gap-4 text-sm">
    <div>
        <p class="text-slate-400">No. Referensi / Invoice</p>
        <p class="text-white font-semibold"><?= htmlspecialchars($header['no_referensi']) ?: '-' ?></p>
    </div>
    <div>
        <p class="text-slate-400">Supplier</p>
        <p class="text-white font-semibold"><?= htmlspecialchars($header['nama_supplier']) ?: 'Umum' ?></p>
    </div>
    <div>
        <p class="text-slate-400">Tanggal Masuk</p>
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
            <th class="px-4 py-3 text-center">Qty Masuk</th>
            <th class="px-4 py-3 text-right">Harga Beli/Unit</th>
            <th class="px-4 py-3 text-right">Subtotal</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-700">
        <?php 
        $grand_total = 0;
        foreach ($details as $d): 
            $grand_total += $d['subtotal'];
        ?>
        <tr class="hover:bg-slate-700/30">
            <td class="px-4 py-3 font-mono text-slate-300"><?= $d['kode_sku'] ?></td>
            <td class="px-4 py-3 text-white font-medium"><?= $d['nama_barang'] ?></td>
            <td class="px-4 py-3 text-center text-white font-bold"><?= number_format($d['qty']) ?> <?= $d['nama_satuan'] ?></td>
            <td class="px-4 py-3 text-right text-slate-300">Rp <?= number_format($d['harga_beli'], 0, ',', '.') ?></td>
            <td class="px-4 py-3 text-right text-white font-semibold">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot class="border-t border-slate-700">
        <tr>
            <td colspan="4" class="px-4 py-3 text-right text-slate-400 font-semibold uppercase text-xs">Grand Total</td>
            <td class="px-4 py-3 text-right text-lg text-white font-bold">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
        </tr>
    </tfoot>
</table>