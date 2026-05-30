<!-- Topbar -->
<header class="h-16 bg-abbasy-topbar border-b border-slate-700 flex items-center justify-between px-6">
    <!-- Kiri: Hamburger Menu (Mobile) & Judul -->
    <div class="flex items-center">
        <button id="toggle-sidebar" class="md:hidden text-slate-400 hover:text-white mr-4">
            <i class="fas fa-bars text-xl"></i>
        </button>
        <h1 class="text-lg font-semibold text-white"><?= isset($page_title) ? $page_title : 'Dashboard' ?></h1>
    </div>

    <!-- Kanan: Notif & Profil -->
    <div class="flex items-center space-x-4">
        <!-- Notifikasi Stok Menipis -->
        <?php
        $stmt_low = $pdo->query("SELECT COUNT(*) as total FROM barang WHERE stok <= stok_minimum");
        $low_stock_count = $stmt_low->fetch()['total'];
        ?>
        <button class="relative text-slate-400 hover:text-white transition-colors">
            <i class="fas fa-bell text-lg"></i>
            <?php if ($low_stock_count > 0): ?>
                <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-4 w-4 flex items-center justify-center">
                    <?= $low_stock_count ?>
                </span>
            <?php endif; ?>
        </button>

        <!-- Profil User -->
        <div class="flex items-center space-x-3 border-l border-slate-700 pl-4">
            <div class="w-8 h-8 bg-abbasy-blue rounded-full flex items-center justify-center text-white text-sm font-bold">
                <?= strtoupper(substr($current_user['nama'], 0, 1)) ?>
            </div>
            <div class="hidden md:block">
                <p class="text-sm font-medium text-white"><?= htmlspecialchars($current_user['nama']) ?></p>
                <p class="text-xs text-slate-400"><?= $current_user['role'] ?></p>
            </div>
        </div>
    </div>
</header>