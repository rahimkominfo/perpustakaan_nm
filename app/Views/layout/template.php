<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= esc($title ?? 'Dashboard') ?> - Perpustakaan Masjid Nailul Maram</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "on-surface": "#141b2b",
              "background": "#f9f9ff",
              "primary-fixed-dim": "#95d3ba",
              "on-tertiary-fixed-variant": "#005236",
              "surface-container-highest": "#dce2f7",
              "inverse-surface": "#293040",
              "on-tertiary": "#ffffff",
              "secondary": "#795900",
              "surface-container-high": "#e1e8fd",
              "on-primary-container": "#80bea6",
              "on-tertiary-container": "#31c98f",
              "on-primary-fixed": "#002117",
              "tertiary-fixed-dim": "#4edea3",
              "on-secondary-fixed": "#261a00",
              "on-tertiary-fixed": "#002113",
              "secondary-fixed-dim": "#eec058",
              "surface-container-lowest": "#ffffff",
              "secondary-container": "#fece65",
              "on-secondary-container": "#755700",
              "on-secondary-fixed-variant": "#5b4300",
              "surface-container": "#e9edff",
              "error-container": "#ffdad6",
              "on-error-container": "#93000a",
              "surface": "#f9f9ff",
              "outline-variant": "#bfc9c3",
              "inverse-primary": "#95d3ba",
              "primary-container": "#064e3b",
              "on-error": "#ffffff",
              "on-background": "#141b2b",
              "surface-variant": "#dce2f7",
              "surface-tint": "#2b6954",
              "inverse-on-surface": "#edf0ff",
              "primary-fixed": "#b0f0d6",
              "tertiary-container": "#004f34",
              "on-surface-variant": "#404944",
              "on-secondary": "#ffffff",
              "outline": "#707974",
              "surface-container-low": "#f1f3ff",
              "on-primary": "#ffffff",
              "error": "#ba1a1a",
              "primary": "#003527",
              "tertiary-fixed": "#6ffbbe",
              "surface-bright": "#f9f9ff",
              "secondary-fixed": "#ffdf9f",
              "on-primary-fixed-variant": "#0b513d",
              "surface-dim": "#d3daef",
              "tertiary": "#003623"
            },
            fontFamily: {
              "headline": ["Plus Jakarta Sans"],
              "body": ["Inter"],
              "label": ["Inter"]
            },
            borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
          },
        },
      }
    </script>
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
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
    <!-- SideNavBar -->
    <?= $this->include('layout/sidebar') ?>

    <!-- Main Content Canvas -->
    <main class="flex-1 ml-64 p-12 pattern-overlay min-h-screen">
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
