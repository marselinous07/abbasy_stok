<?php
// pages/laporan/mutasi_stok.php
require_once '../../includes/auth.php';
 $page_title = "Laporan Mutasi Stok";

// Cek apakah user sudah memilih filter atau belum
 $is_filtered = isset($_GET['start']) && isset($_GET['end']);

if ($is_filtered) {
    $start_date = $_GET['start'];
    $end_date = $_GET['end'];
} else {
    $start_date = '';
    $end_date = '';
}

 $data_mutasi = [];

// Query hanya dijalankan jika user sudah memilih periode
if ($is_filtered) {
    // Ambil semua data barang
    $barangs = $pdo->query("SELECT b.id, b.kode_sku, b.nama_barang, b.stok as stok_saat_ini, k.nama_kategori, s.nama_satuan 
                            FROM barang b 
                            JOIN kategori k ON b.kategori_id = k.id 
                            JOIN satuan s ON b.satuan_id = s.id 
                            ORDER BY b.nama_barang ASC")->fetchAll();

    foreach ($barangs as $b) {
        // 1. Hitung Total Barang Masuk dalam periode
        $stmt_m = $pdo->prepare("SELECT COALESCE(SUM(qty), 0) FROM barang_masuk_detail bmd JOIN barang_masuk bm ON bmd.barang_masuk_id = bm.id WHERE bmd.barang_id = ? AND bm.tanggal BETWEEN ? AND ?");
        $stmt_m->execute([$b['id'], $start_date, $end_date]);
        $masuk = $stmt_m->fetchColumn();

        // 2. Hitung Total Barang Keluar dalam periode
        $stmt_k = $pdo->prepare("SELECT COALESCE(SUM(qty), 0) FROM barang_keluar_detail bkd JOIN barang_keluar bk ON bkd.barang_keluar_id = bk.id WHERE bkd.barang_id = ? AND bk.tanggal BETWEEN ? AND ?");
        $stmt_k->execute([$b['id'], $start_date, $end_date]);
        $keluar = $stmt_k->fetchColumn();

        // 3. Hitung Stok Awal (Rumus: Stok Saat Ini - Masuk + Keluar)
        $stok_awal = $b['stok_saat_ini'] - $masuk + $keluar;
        $stok_akhir = $b['stok_saat_ini'];

        // OTOMATIS SEMBUNYIKAN BARANG TANPA TRANSAKSI (Masuk & Keluar = 0)
        if ($masuk == 0 && $keluar == 0) {
            continue; // Lewati barang ini, jangan dimasukkan ke array
        }

        $data_mutasi[] = [
            'kode_sku' => $b['kode_sku'],
            'nama_barang' => $b['nama_barang'],
            'kategori' => $b['nama_kategori'],
            'satuan' => $b['nama_satuan'],
            'stok_awal' => $stok_awal,
            'masuk' => $masuk,
            'keluar' => $keluar,
            'stok_akhir' => $stok_akhir
        ];
    }
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-auto p-6 bg-abbasy-bg">
    
    <!-- Action Bar Filter & Cetak -->
    <div class="bg-abbasy-card p-4 rounded-xl border border-slate-700 mb-6 no-print">
        <form action="" method="GET" id="filterForm" class="flex flex-col md:flex-row items-center gap-4">
            
            <!-- Tombol Preset Cepat (Ditambah: Minggu Ini) -->
            <div class="flex gap-2">
                <?php 
                    // Logika warna tombol aktif
                    $is_today = ($start_date == date('Y-m-d') && $end_date == date('Y-m-d'));
                    
                    $is_week = false;
                    $monday_this_week = date('Y-m-d', strtotime('monday this week'));
                    $sunday_this_week = date('Y-m-d', strtotime('sunday this week'));
                    if ($start_date == $monday_this_week && $end_date == $sunday_this_week) $is_week = true;

                    $is_month = ($start_date == date('Y-m-01') && $end_date == date('Y-m-t'));
                    $is_year = ($start_date == date('Y-01-01') && $end_date == date('Y-12-31'));
                ?>
                <button type="button" onclick="setPreset('today')" class="px-3 py-2 <?= $is_today ? 'bg-abbasy-blue shadow-lg shadow-blue-500/20' : 'bg-slate-700 hover:bg-slate-600' ?> text-white rounded-lg text-xs font-medium transition-colors">Hari Ini</button>
                <button type="button" onclick="setPreset('week')" class="px-3 py-2 <?= $is_week ? 'bg-abbasy-blue shadow-lg shadow-blue-500/20' : 'bg-slate-700 hover:bg-slate-600' ?> text-white rounded-lg text-xs font-medium transition-colors">Minggu Ini</button>
                <button type="button" onclick="setPreset('month')" class="px-3 py-2 <?= $is_month ? 'bg-abbasy-blue shadow-lg shadow-blue-500/20' : 'bg-slate-700 hover:bg-slate-600' ?> text-white rounded-lg text-xs font-medium transition-colors">Bulan Ini</button>
                <button type="button" onclick="setPreset('year')" class="px-3 py-2 <?= $is_year ? 'bg-abbasy-blue shadow-lg shadow-blue-500/20' : 'bg-slate-700 hover:bg-slate-600' ?> text-white rounded-lg text-xs font-medium transition-colors">Tahun Ini</button>
            </div>

            <!-- Input Tanggal Manual -->
            <div class="flex items-center gap-2 flex-1">
                <input type="date" name="start" id="start_date" value="<?= $start_date ?>" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-abbasy-blue">
                <span class="text-slate-400">s/d</span>
                <input type="date" name="end" id="end_date" value="<?= $end_date ?>" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-abbasy-blue">
            </div>

            <div class="flex gap-4 items-center">
                <!-- Checkbox sudah dihapus sesuai permintaan -->
                <button type="submit" class="bg-abbasy-blue hover:bg-abbasy-blue-hover text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors"><i class="fas fa-filter mr-1"></i> Filter</button>
                <button type="button" onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors"><i class="fas fa-print mr-1"></i> Cetak</button>
            </div>
        </form>
    </div>

    <!-- Tampilan Jika BELUM Memilih Filter -->
    <?php if (!$is_filtered): ?>
    <div class="bg-abbasy-card rounded-xl border border-slate-700 p-20 text-center">
        <i class="fas fa-calendar-check text-6xl text-slate-600 mb-6"></i>
        <h2 class="text-2xl font-bold text-white mb-3">Pilih Periode Laporan</h2>
        <p class="text-slate-400 max-w-md mx-auto">Silakan pilih rentang tanggal atau klik tombol (Hari Ini, Minggu Ini, Bulan Ini, Tahun Ini) untuk menampilkan data mutasi stok.</p>
    </div>

    <!-- Tampilan Jika SUDAH Memilih Filter -->
    <?php else: ?>
    
    <!-- Info Periode -->
    <div class="bg-blue-500/10 border border-blue-500/30 text-blue-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3 no-print">
        <i class="fas fa-calendar-alt"></i>
        <span>Menampilkan mutasi stok untuk periode: <b class="text-white"><?= date('d M Y', strtotime($start_date)) ?></b> s/d <b class="text-white"><?= date('d M Y', strtotime($end_date)) ?></b></span>
    </div>

    <!-- Area Cetak -->
    <div id="print-area" class="bg-abbasy-card rounded-xl border border-slate-700 overflow-hidden p-6">
        <div class="hidden print:block mb-6 border-b-2 border-black pb-4 text-center">
            <h1 class="text-2xl font-bold text-black">ABBASY DIGITAL PRINTING</h1>
            <p class="text-sm text-gray-700">Laporan Mutasi Stok Periode: <?= date('d M Y', strtotime($start_date)) ?> s/d <?= date('d M Y', strtotime($end_date)) ?></p>
        </div>

        <div class="overflow-x-auto">
    <table class="w-full text-left text-sm min-w-[800px]">
                <thead class="bg-slate-800 text-slate-400 uppercase text-xs tracking-wider print:bg-gray-200 print:text-black">
                    <tr>
                        <th class="px-4 py-3" rowspan="2">Kode SKU</th>
                        <th class="px-4 py-3" rowspan="2">Nama Barang</th>
                        <th class="px-4 py-3 text-center" rowspan="2">Stok Awal</th>
                        <th class="px-4 py-3 text-center border-b border-slate-600 print:border-gray-400" colspan="2">Pergerakan</th>
                        <th class="px-4 py-3 text-center" rowspan="2">Stok Akhir</th>
                    </tr>
                    <tr class="bg-slate-800 text-slate-400 uppercase text-xs tracking-wider print:bg-gray-200 print:text-black">
                        <th class="px-4 py-3 text-center text-green-400">Masuk (+)</th>
                        <th class="px-4 py-3 text-center text-red-400">Keluar (-)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700 print:divide-gray-300">
                    <?php if(count($data_mutasi) > 0): ?>
                        <?php foreach ($data_mutasi as $dm): ?>
                        <tr class="hover:bg-slate-700/30 transition-colors print:hover:bg-transparent print:text-black">
                            <td class="px-4 py-3 font-mono text-slate-300 print:text-gray-700"><?= $dm['kode_sku'] ?></td>
                            <td class="px-4 py-3 font-medium text-white print:text-black">
                                <?= $dm['nama_barang'] ?>
                                <span class="text-xs text-slate-500 print:text-gray-500 block"><?= $dm['kategori'] ?></span>
                            </td>
                            <td class="px-4 py-3 text-center font-semibold text-white print:text-black"><?= number_format($dm['stok_awal']) ?> <?= $dm['satuan'] ?></td>
                            <td class="px-4 py-3 text-center font-semibold text-green-400 print:text-green-600">+ <?= number_format($dm['masuk']) ?></td>
                            <td class="px-4 py-3 text-center font-semibold text-red-400 print:text-red-600">- <?= number_format($dm['keluar']) ?></td>
                            <td class="px-4 py-3 text-center font-bold text-white print:text-black"><?= number_format($dm['stok_akhir']) ?> <?= $dm['satuan'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                Tidak ada pergerakan stok pada periode ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php endif; ?>

</main>

<?php include '../../includes/footer.php'; ?>

<!-- Script Preset yang Auto-Submit -->
<script>
// Fungsi bantu untuk format tanggal ke YYYY-MM-DD sesuai waktu lokal (Tanpa bug timezone)
function formatLocalDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function setPreset(type) {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const today = new Date();
    
    if (type === 'today') {
        startInput.value = formatLocalDate(today);
        endInput.value = formatLocalDate(today);
        
    } else if (type === 'week') {
        // Logika Minggu Ini (Senin - Minggu)
        const dayOfWeek = today.getDay(); // 0 = Minggu, 1 = Senin, dst
        const mondayOffset = dayOfWeek === 0 ? -6 : 1 - dayOfWeek;
        
        const monday = new Date(today);
        monday.setDate(today.getDate() + mondayOffset);
        
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);
        
        startInput.value = formatLocalDate(monday);
        endInput.value = formatLocalDate(sunday);
        
    } else if (type === 'month') {
        // Logika Bulan Ini
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        
        startInput.value = formatLocalDate(firstDay);
        endInput.value = formatLocalDate(lastDay);
        
    } else if (type === 'year') {
        startInput.value = `${today.getFullYear()}-01-01`;
        endInput.value = `${today.getFullYear()}-12-31`;
    }
    
    // Langsung kirim form saat preset diklik
    document.getElementById('filterForm').submit();
}
</script>