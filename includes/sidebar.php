<?php
// Ambil nama file dan folder saat ini untuk penanda menu aktif
 $current_path = $_SERVER['REQUEST_URI'];
?>

<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-abbasy-sidebar border-r border-slate-700 flex flex-col transition-all duration-300">
    <!-- Logo Area -->
    <div class="h-16 flex items-center px-6 border-b border-slate-700">
        <img src="/abbasy_stok/assets/img/logo.png" alt="Logo" class="w-9 h-9 object-contain">
        <span class="ml-3 text-lg font-bold text-white tracking-wide">ABBASY</span>
    </div>

    <!-- Menu Navigasi -->
    <nav class="flex-1 overflow-y-auto py-4 px-3">
        <ul class="space-y-1">
            
            <!-- Dashboard -->
            <li>
                <a href="<?= $base_url ?>/dashboard.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, 'dashboard.php') !== false) ? 'bg-abbasy-blue text-white shadow-lg shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="ml-3 text-sm font-medium">Dashboard</span>
                </a>
            </li>

            <!-- MANAJEMEN STOK (Struktur Awal) -->
            <li class="pt-3">
                <span class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Manajemen Stok</span>
            </li>
            
            <li>
                <a href="<?= $base_url ?>/barang/index.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, '/barang/') !== false) ? 'bg-abbasy-blue text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-boxes-stacked w-5"></i>
                    <span class="ml-3 text-sm font-medium">Master Barang</span>
                </a>
            </li>

            <!-- Barang Masuk, Keluar, Supplier (Hanya untuk Admin & Operator) -->
            <?php if (in_array($current_user['role'], ['Admin', 'Operator'])): ?>
            <li>
                <a href="<?= $base_url ?>/barang_masuk/index.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, '/barang_masuk/') !== false) ? 'bg-abbasy-blue text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-arrow-down w-5"></i>
                    <span class="ml-3 text-sm font-medium">Barang Masuk</span>
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/barang_keluar/index.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, '/barang_keluar/') !== false) ? 'bg-abbasy-blue text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-arrow-up w-5"></i>
                    <span class="ml-3 text-sm font-medium">Barang Keluar</span>
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/supplier/index.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, '/supplier/') !== false) ? 'bg-abbasy-blue text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-truck w-5"></i>
                    <span class="ml-3 text-sm font-medium">Data Supplier</span>
                </a>
            </li>
            <?php endif; ?>

            <!-- ADMINISTRASI -->
            <?php if (in_array($current_user['role'], ['Admin', 'Pemimpin'])): ?>
            <li class="pt-3">
                <span class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Administrasi</span>
            </li>
            <li>
                <a href="<?= $base_url ?>/laporan/stok.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, '/laporan/stok.php') !== false) ? 'bg-abbasy-blue text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-box w-5"></i>
                    <span class="ml-3 text-sm font-medium">Laporan Stok Saat Ini</span>
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/laporan/mutasi_stok.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, '/laporan/mutasi_stok.php') !== false) ? 'bg-abbasy-blue text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="ml-3 text-sm font-medium">Laporan Mutasi Stok</span>
                </a>
            </li>
            <?php endif; ?>

            <!-- MANAJEMEN USER (Hanya Admin) -->
            <?php if ($current_user['role'] == 'Admin'): ?>
            <li>
                <a href="<?= $base_url ?>/user/index.php" 
                   class="flex items-center px-4 py-2.5 rounded-lg transition-colors <?= (strpos($current_path, '/user/') !== false) ? 'bg-abbasy-blue text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                    <i class="fas fa-users-cog w-5"></i>
                    <span class="ml-3 text-sm font-medium">Manajemen User</span>
                </a>
            </li>
            <?php endif; ?>

        </ul>
    </nav>

    <!-- Logout Button -->
    <div class="p-3 border-t border-slate-700">
        <a href="/abbasy_stok/index.php?logout=true" class="flex items-center px-4 py-2.5 rounded-lg text-red-400 hover:bg-red-500/10 transition-colors">
            <i class="fas fa-sign-out-alt w-5"></i>
            <span class="ml-3 text-sm font-medium">Keluar</span>
        </a>
    </div>
</aside>