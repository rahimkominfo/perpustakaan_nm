<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Register | Perpustakaan Masjid Jami Nailul Maram</title>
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
        .minimal-input {
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(191, 201, 195, 0.4);
            border-radius: 0;
            padding-left: 0;
            padding-right: 0;
            transition: border-color 0.3s ease
        }
        .minimal-input:focus {
            outline: none;
            box-shadow: none;
            border-bottom: 2px solid #795900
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
            <p class="text-on-surface-variant font-medium tracking-wide text-sm uppercase opacity-70">Create Your Academic Sanctuary</p>
        </div>

        <div class="w-full max-w-xl bg-white p-8 md:p-12 rounded-xl shadow-[0_30px_60px_-15px_rgba(20,27,43,0.06)] border border-outline-variant/10">
            <form action="<?= base_url('register') ?>" class="space-y-8" method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-8">
                    <div class="relative flex flex-col">
                        <label class="text-[11px] font-bold text-secondary mb-1 uppercase tracking-widest">Full Name</label>
                        <input class="minimal-input py-2 text-on-surface placeholder:text-outline-variant/60" name="full_name" placeholder="Enter your full name" required type="text"/>
                    </div>
                    <div class="relative flex flex-col">
                        <label class="text-[11px] font-bold text-secondary mb-1 uppercase tracking-widest">Email Address</label>
                        <input class="minimal-input py-2 text-on-surface placeholder:text-outline-variant/60" name="email" placeholder="email@example.com" required type="email"/>
                    </div>
                    <div class="relative flex flex-col">
                        <label class="text-[11px] font-bold text-secondary mb-1 uppercase tracking-widest">Username</label>
                        <input class="minimal-input py-2 text-on-surface placeholder:text-outline-variant/60" name="username" placeholder="Choose a handle" required type="text"/>
                    </div>
                    <div class="hidden md:block"></div>
                    <div class="relative flex flex-col">
                        <label class="text-[11px] font-bold text-secondary mb-1 uppercase tracking-widest">Password</label>
                        <input class="minimal-input py-2 text-on-surface placeholder:text-outline-variant/60" name="password" placeholder="••••••••" required type="password"/>
                    </div>
                    <div class="relative flex flex-col">
                        <label class="text-[11px] font-bold text-secondary mb-1 uppercase tracking-widest">Confirm Password</label>
                        <input class="minimal-input py-2 text-on-surface placeholder:text-outline-variant/60" name="confirm_password" placeholder="••••••••" required type="password"/>
                    </div>
                </div>
                <div class="flex items-start space-x-3 pt-2">
                    <input class="h-4 w-4 rounded border-outline-variant text-primary-700 focus:ring-primary-900" id="terms" name="terms" required type="checkbox"/>
                    <label class="text-sm text-on-surface-variant leading-relaxed" for="terms">
                        I agree to the <a class="text-primary-700 font-semibold hover:underline transition-all" href="#">terms and conditions</a> of the Sacred Archive.
                    </label>
                </div>
                <div class="flex flex-col space-y-4 pt-4">
                    <button class="w-full bg-primary-900 text-white py-4 px-6 rounded-md font-heading font-bold text-lg shadow-lg shadow-primary-900/20 hover:opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-3" type="submit">
                        Create Account
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <div class="flex items-center justify-center space-x-2 pt-2">
                        <span class="text-sm text-on-surface-variant">Already have an account?</span>
                        <a class="text-sm font-bold text-primary-700 hover:text-primary-900 transition-colors uppercase tracking-tight flex items-center gap-1" href="<?= base_url('login') ?>">
                            Back to Login
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </main>
    <footer class="relative z-10 w-full py-8 px-8 text-center">
        <p class="text-[0.75rem] font-body text-on-surface-variant/60 uppercase tracking-widest">
            © 2024 Digital Library Excellence. All rights reserved.
        </p>
    </footer>
</body>
</html>
