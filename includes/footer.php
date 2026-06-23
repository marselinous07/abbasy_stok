        <!-- Area Konten Utama (Penutup dari index) -->
        </main>
    </div>
</div>

<!-- Script Dasar -->
<script>
    // Toggle Sidebar untuk Mobile (Opsional, jika dibutuhkan)
    const toggleBtn = document.getElementById('toggle-sidebar');
    const sidebar = document.getElementById('sidebar');
    if(toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    }

    // Fungsi Logout
    const logoutBtn = document.querySelector('a[href*="logout=true"]');
    if(logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if(!confirm('Apakah Anda yakin ingin keluar?')) {
                e.preventDefault();
            }
        });
    }
</script>
</main>
    </div>
</div>

<!-- Script Dasar -->
<script>
    // Toggle Sidebar untuk Mobile (Opsional, jika dibutuhkan)
    const toggleBtn = document.getElementById('toggle-sidebar');
    const sidebar = document.getElementById('sidebar');
    if(toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    }

    // Fungsi Logout
    const logoutBtn = document.querySelector('a[href*="logout=true"]');
    if(logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if(!confirm('Apakah Anda yakin ingin keluar?')) {
                e.preventDefault();
            }
        });
    }
</script>

<!-- Script untuk Chart.js (Grafik Dashboard) -->
<script>
    const ctx = document.getElementById('stockChart');
    if(ctx) {
        // Ambil data dinamis dari PHP, jika tidak ada set jadi array kosong
        const labels = <?= json_encode(isset($chart_labels) ? $chart_labels : []) ?>;
        const dataMasuk = <?= json_encode(isset($chart_masuk) ? $chart_masuk : []) ?>;
        const dataKeluar = <?= json_encode(isset($chart_keluar) ? $chart_keluar : []) ?>;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Barang Masuk',
                    data: dataMasuk,
                    backgroundColor: 'rgba(59, 130, 246, 0.5)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }, {
                    label: 'Barang Keluar',
                    data: dataKeluar,
                    backgroundColor: 'rgba(249, 115, 22, 0.5)',
                    borderColor: 'rgba(249, 115, 22, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#94a3b8' } } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#334155' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                }
            }
        });
    }
</script>
</script>
</body>
<!-- TAMBAHKAN SCRIPT INI: Library SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</html>
</body>
</html>