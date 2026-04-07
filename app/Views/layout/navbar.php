<nav class="fixed top-0 w-full z-50 bg-white/80 dark:bg-emerald-950/80 backdrop-blur-xl shadow-xl shadow-emerald-900/5 dark:shadow-none">
    <div class="flex justify-between items-center px-8 py-4 max-w-full mx-auto">
        <div class="flex items-center gap-8">
            <span class="text-xl font-extrabold tracking-tight text-emerald-900 dark:text-emerald-50 font-headline">Perpustakaan Masjid Nailul Maram</span>
            <div class="hidden md:flex gap-6 items-center">
                <a class="<?= url_is('') ? 'text-emerald-700 dark:text-amber-400 font-bold border-b-2 border-amber-400 pb-1' : 'text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-600 dark:hover:text-amber-300 transition-all duration-300' ?> font-label" href="<?= base_url() ?>">Beranda</a>
                <a class="<?= url_is('tulisan*') ? 'text-emerald-700 dark:text-amber-400 font-bold border-b-2 border-amber-400 pb-1' : 'text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-600 dark:hover:text-amber-300 transition-all duration-300' ?> font-label" href="<?= base_url('tulisan') ?>">Tulisan</a>
                <a class="<?= url_is('katalog*') ? 'text-emerald-700 dark:text-amber-400 font-bold border-b-2 border-amber-400 pb-1' : 'text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-600 dark:hover:text-amber-300 transition-all duration-300' ?> font-label" href="<?= base_url('katalog-buku') ?>">Katalog Buku</a>
                <a class="<?= url_is('arsip*') ? 'text-emerald-700 dark:text-amber-400 font-bold border-b-2 border-amber-400 pb-1' : 'text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-600 dark:hover:text-amber-300 transition-all duration-300' ?> font-label" href="#">Arsip</a>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative hidden lg:block">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline scale-95" data-icon="search">search</span>
                <input class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-secondary w-64 text-sm transition-all duration-300" placeholder="Cari tulisan, buku, atau media..." type="text"/>
            </div>
            <a href="<?= base_url('dashboard') ?>" class="bg-primary text-on-primary px-6 py-2 rounded-xl font-semibold hover:scale-95 duration-200 ease-in-out transition-all">Login/Dashboard</a>
        </div>
    </div>
</nav>
