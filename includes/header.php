<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Stok - Abbasy Digital Printing</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'abbasy-bg': '#0f172a',
                        'abbasy-sidebar': '#1e293b',
                        'abbasy-card': '#1e293b',
                        'abbasy-blue': '#3b82f6',
                        'abbasy-blue-hover': '#2563eb',
                        'abbasy-topbar': '#0f172a',
                    },
                    fontFamily: {
                        'jakarta': ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 3px; }
        /* Tambahkan di dalam <style> di includes/header.php */
@media print {
    body { background: white; color: black; }
    aside, .no-print, footer { display: none !important; }
    main { margin: 0 !important; padding: 0 !important; background: white !important; }
    .print\:block { display: block !important; }
    .print\:text-black, .print\:text-black * { color: black !important; border-color: black !important; }
    .print\:bg-transparent { background: transparent !important; }
    .shadow-lg, .shadow-2xl { box-shadow: none !important; }
}
    </style>
</head>
<body class="bg-abbasy-bg text-slate-200">

<!-- Wrapper Utama: Sidebar + Content -->
<div class="flex h-screen overflow-hidden">