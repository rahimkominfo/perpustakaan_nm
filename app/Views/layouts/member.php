<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= $title ?? 'Member Dashboard - Perpustakaan Masjid Nailul Maram' ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries,typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .pattern-overlay {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l15 30-15 30L15 30z' fill='%23064e3b' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#ECFDF5', 100: '#D1FAE5',
                            500: '#10B981', 700: '#047857', 900: '#064E3B'
                        },
                        gold: { 100: '#FDF6E3', 500: '#D4A843' },
                        secondary: "#795900",
                        surface: "#f9f9ff",
                        "on-surface": "#141b2b",
                        "on-surface-variant": "#404944",
                        "outline-variant": "#bfc9c3",
                    },
                    fontFamily: {
                        heading: ['"Plus Jakarta Sans"', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <?= $this->renderSection('styles') ?>
</head>
<body class="bg-surface text-on-surface flex min-h-screen" x-data="{ sidebarOpen: false }">
    <?= $this->include('components/_sidebar_member') ?>

    <div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
        <!-- Mobile Header -->
        <header class="lg:hidden flex items-center justify-between p-4 bg-emerald-50 border-b border-emerald-100/20 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="p-2 text-emerald-900 focus:outline-none">
                    <span class="material-symbols-outlined text-3xl">menu</span>
                </button>
                <h2 class="text-sm font-bold text-emerald-800 tracking-tight">Perpustakaan Masjid</h2>
            </div>
            <div class="w-8 h-8 rounded-full bg-primary-500 overflow-hidden">
                <img alt="User Profile Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDONPqvedzOQuV_JqqyguiaO7gpwlvGCBQKEJds3h37YkAUTzFt-mrjR8QbDNQOrrwJanp5vZ9bJE80Tl5yYCCJHltkq7M3Gf5GLzgVi4ljAAdDU-iqlGcpbEVlhdJzakPPFg9bfeuq4Po5zFIVqxFDgngTKPCUU8ttoWxvGW5GHzC-6dER9QTkBB6r72jQelksoDHEuB7Nt6ZHHGYpHFmqvI2moRZmAdASzoJ_p3zbP_clPdtPaDqIDNisd1VcTh0vrZOayZMMq7PR"/>
            </div>
        </header>

        <main class="flex-1 lg:ml-64 p-4 md:p-8 lg:p-12 pattern-overlay">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
