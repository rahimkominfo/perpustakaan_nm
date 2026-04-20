<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login | Perpustakaan Masjid Nailul Maram</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .islamic-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l2.5 7.5L40 10l-7.5 2.5L30 20l-2.5-7.5L20 10l7.5-2.5L30 0zm0 40l2.5 7.5L40 50l-7.5 2.5L30 60l-2.5-7.5L20 50l7.5-2.5L30 40zM0 30l7.5 2.5L10 40l2.5-7.5L20 30l-7.5-2.5L10 20l-2.5 7.5L0 30zm40 0l7.5 2.5L50 40l2.5-7.5L60 30l-7.5-2.5L50 20l-2.5 7.5L40 30z' fill='%232b6954' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
    </style>
    <script>
        tailwind.config = {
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
</head>
<body class="bg-surface font-body text-on-surface overflow-x-hidden">
    <div class="fixed inset-0 islamic-pattern pointer-events-none z-0"></div>
    <main class="relative z-10 min-h-screen flex flex-col items-center justify-center p-6 md:p-12">
        <div class="mb-12 text-center max-w-md">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-primary-900 rounded-full mb-6 shadow-xl ring-4 ring-primary-700/20">
                <span class="material-symbols-outlined text-gold-500 text-4xl" style="font-variation-settings: 'FILL' 1;">auto_stories</span>
            </div>
            <h1 class="font-heading text-3xl md:text-4xl font-extrabold tracking-tighter text-primary-900 leading-tight mb-2">
                Perpustakaan Masjid Jami Nailul Maram
            </h1>
            <!-- <p class="text-on-surface-variant font-medium tracking-wide text-sm uppercase opacity-70">Digital Sacred Archive</p> -->
        </div>

        <div class="w-full max-w-[440px] bg-white rounded-xl shadow-[0_32px_64px_-12px_rgba(0,53,39,0.08)] overflow-hidden border border-outline-variant/10">
            <div class="p-8 md:p-10">
                <div class="flex flex-col gap-2 mb-8">
                    <h2 class="font-heading text-2xl font-bold text-on-surface">Welcome Back</h2>
                    <p class="text-on-surface-variant text-sm">Please enter your credentials to access the archive.</p>
                </div>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="mb-6 p-3 bg-emerald-50 text-emerald-800 rounded-lg text-sm flex items-center gap-2 border border-emerald-200">
                        <span class="material-symbols-outlined text-lg">check_circle</span>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="mb-6 p-3 bg-red-50 text-red-700 rounded-lg text-sm flex items-center gap-2 border border-red-200">
                        <span class="material-symbols-outlined text-lg">error</span>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="mb-6 p-3 bg-red-50 text-red-700 rounded-lg text-sm border border-red-200">
                        <ul class="list-disc list-inside space-y-1">
                            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form class="space-y-6" action="<?= base_url('login') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="relative group">
                        <label class="block text-[11px] font-bold text-secondary uppercase tracking-[0.1em] mb-1">Username</label>
                        <div class="relative flex items-center border-b border-outline-variant group-focus-within:border-primary-700 transition-colors duration-300">
                            <span class="material-symbols-outlined text-on-surface-variant absolute left-0 text-[20px]">person</span>
                            <input class="w-full pl-8 pr-0 py-3 bg-transparent border-none focus:ring-0 text-on-surface placeholder:text-on-surface-variant/40 text-[0.9375rem]" name="identity" placeholder="Enter your email" type="text" required/>
                        </div>
                    </div>
                    <div class="relative group">
                        <div class="flex justify-between items-end mb-1">
                            <label class="block text-[11px] font-bold text-secondary uppercase tracking-[0.1em]">Password</label>
                            <!-- <a class="text-[11px] font-bold text-primary-700 hover:text-primary-900 transition-colors uppercase tracking-[0.05em]" href="#">Forgot Password?</a> -->
                        </div>
                        <div class="relative flex items-center border-b border-outline-variant group-focus-within:border-primary-700 transition-colors duration-300">
                            <span class="material-symbols-outlined text-on-surface-variant absolute left-0 text-[20px]">lock</span>
                            <input class="w-full pl-8 pr-10 py-3 bg-transparent border-none focus:ring-0 text-on-surface placeholder:text-on-surface-variant/40 text-[0.9375rem]" name="password" placeholder="••••••••" type="password" required/>
                        </div>
                    </div>
                    <!-- <div class="flex items-center gap-3">
                        <input class="h-4 w-4 rounded border-outline-variant text-primary-700 focus:ring-primary-500/20" id="remember-me" type="checkbox"/>
                        <label class="text-sm text-on-surface-variant font-medium cursor-pointer" for="remember-me">Remember Me</label>
                    </div> -->
                    <button class="w-full py-4 px-6 bg-gradient-to-r from-primary-900 to-primary-700 text-white font-bold rounded-lg shadow-lg shadow-primary-900/20 hover:opacity-90 active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-2" type="submit">
                        <span>Sign In</span>
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </button>
                </form>
                <div class="mt-10 pt-8 border-t border-surface-variant text-center">
                    <p class="text-on-surface-variant text-sm">
                        Don't have an account? 
                        <a class="text-primary-700 font-bold hover:underline underline-offset-4 ml-1" href="<?= base_url('register') ?>">Register Now</a>
                    </p>
                </div>
            </div>
        </div>
    </main>
    <footer class="relative z-10 w-full bg-primary-900 py-12 px-8">
        <div class="flex flex-col md:flex-row justify-between items-center max-w-7xl mx-auto gap-8">
            <!-- <div class="text-lg font-bold text-gold-500">Sacred Archive</div>
            <div class="flex gap-8">
                <a class="text-primary-100/60 hover:text-gold-500 text-[0.875rem] transition-colors" href="#">Privacy Policy</a>
                <a class="text-primary-100/60 hover:text-gold-500 text-[0.875rem] transition-colors" href="#">Terms of Service</a>
                <a class="text-primary-100/60 hover:text-gold-500 text-[0.875rem] transition-colors" href="#">Support</a>
            </div> -->
            <div class="text-primary-100 text-[0.875rem] opacity-60">
                © 2026 Perpustakaan Nailul Maram
            </div>
        </div>
    </footer>
</body>
</html>
