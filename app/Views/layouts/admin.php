<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= $title ?? 'Admin Dashboard - Jami Nailul Maram' ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries,typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
        .islamic-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l5.878 18.09h19.022l-15.39 11.18 5.878 18.09L30 36.18l-15.39 11.18 5.878-18.09L5.1 18.09h19.022L30 0z' fill='%23064e3b' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        .glass-effect {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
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
                        "primary-container": "#064e3b",
                        "secondary-container": "#fece65",
                        "on-secondary-container": "#755700",
                        "error": "#ba1a1a",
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
<body class="bg-surface text-on-surface antialiased overflow-x-hidden" x-data="{ sidebarOpen: false }">
    <?= $this->include('components/_sidebar_admin') ?>

    <main class="ml-0 lg:ml-72 min-h-screen relative islamic-pattern">
        <?= $this->include('components/_topbar_admin') ?>
        
        <div class="p-4 md:p-8 space-y-12">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
