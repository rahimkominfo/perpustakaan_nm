<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-white/80 dark:bg-emerald-950/80 backdrop-blur-xl shadow-xl shadow-emerald-900/5 dark:shadow-none" x-data="{ open: false }">
    <div class="flex justify-between items-center px-8 py-4 max-w-full mx-auto">
        <div class="flex items-center gap-8">
            <a href="<?= base_url('/') ?>" class="flex items-center gap-3 text-xl font-extrabold tracking-tight text-emerald-900 dark:text-emerald-50 font-heading group">
                <img src="<?= base_url('assets/img/logo_masjid.jpeg') ?>" alt="Logo Masjid Nailul Maram" class="w-10 h-10 object-contain rounded-lg group-hover:scale-110 transition-transform duration-300">
                <span class="hidden lg:inline">Perpustakaan Masjid Nailul Maram</span>
                <span class="lg:hidden">Perpustakaan</span>
            </a>
            <div class="hidden md:flex gap-6 items-center font-heading">
                <a class="<?= url_is('/') ? 'text-emerald-700 dark:text-amber-400 font-bold border-b-2 border-amber-400 pb-1' : 'text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-900 transition-all duration-300' ?>" href="<?= base_url('/') ?>">Beranda</a>
                <a class="<?= url_is('tulisan*') ? 'text-emerald-700 dark:text-amber-400 font-bold border-b-2 border-amber-400 pb-1' : 'text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-900 transition-all duration-300' ?>" href="<?= base_url('tulisan') ?>">Tulisan</a>
                <a class="<?= url_is('katalog*') ? 'text-emerald-700 dark:text-amber-400 font-bold border-b-2 border-amber-400 pb-1' : 'text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-900 transition-all duration-300' ?>" href="<?= base_url('katalog-buku') ?>">Katalog Buku</a>
                <div class="relative" x-data="{ openArsip: false }">
                    <button @click="openArsip = !openArsip" @click.away="openArsip = false" class="flex items-center gap-1 text-emerald-800/70 dark:text-emerald-200/70 hover:text-emerald-900 transition-all duration-300">
                        Arsip <span class="material-symbols-outlined text-sm">expand_more</span>
                    </button>
                    <div x-show="openArsip" class="absolute left-0 mt-2 w-48 bg-white border border-emerald-100 rounded-xl shadow-xl py-2 z-50">
                        <a href="<?= base_url('arsip/gambar') ?>" class="block px-4 py-2 text-sm text-emerald-800 hover:bg-emerald-50">🖼️ Galeri Gambar</a>
                        <a href="<?= base_url('arsip/video') ?>" class="block px-4 py-2 text-sm text-emerald-800 hover:bg-emerald-50">🎬 Galeri Video</a>
                        <a href="<?= base_url('arsip/audio') ?>" class="block px-4 py-2 text-sm text-emerald-800 hover:bg-emerald-50">🎧 Galeri Audio</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <!-- <div class="relative hidden lg:block">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant scale-95">search</span>
                <input class="pl-10 pr-4 py-2 bg-emerald-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500 w-64 text-sm transition-all duration-300" placeholder="Cari tulisan, buku, atau media..." type="text"/>
            </div> -->
            <?php if (session()->get('logged_in')): ?>
                <div class="relative" x-data="{ openUser: false }">
                    <button @click="openUser = !openUser" @click.away="openUser = false" class="flex items-center gap-2 bg-primary-50 px-4 py-2 rounded-xl hover:bg-primary-100 transition-colors">
                        <div class="w-8 h-8 rounded-full bg-primary-700 text-white flex items-center justify-center text-sm font-bold">
                            <?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?>
                        </div>
                        <span class="hidden sm:inline text-sm font-semibold text-primary-900"><?= esc(session()->get('user_name')) ?></span>
                        <span class="material-symbols-outlined text-sm text-on-surface-variant">expand_more</span>
                    </button>
                    <div x-show="openUser" class="absolute right-0 mt-2 w-56 bg-white border border-emerald-100 rounded-xl shadow-xl py-2 z-50">
                        <?php if (session()->get('user_role') === 'admin'): ?>
                            <a href="<?= base_url('admin/dashboard') ?>" class="block px-4 py-2 text-sm text-emerald-800 hover:bg-emerald-50">📊 Admin Dashboard</a>
                        <?php else: ?>
                            <a href="<?= base_url('member/dashboard') ?>" class="block px-4 py-2 text-sm text-emerald-800 hover:bg-emerald-50">📊 Dashboard</a>
                        <?php endif; ?>
                        <a href="<?= base_url('member/profil') ?>" class="block px-4 py-2 text-sm text-emerald-800 hover:bg-emerald-50">👤 Profil</a>
                        <div class="border-t border-emerald-100 my-1"></div>
                        <a href="<?= base_url('logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">🚪 Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="bg-primary-700 text-white px-6 py-2 rounded-xl font-semibold hover:scale-95 duration-200 ease-in-out transition-all">Login/Register</a>
            <?php endif; ?>
            <button @click="open = !open" class="md:hidden text-emerald-900">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
    <!-- Mobile Menu -->
    <div x-show="open" class="md:hidden bg-white border-t border-emerald-100 px-8 py-4 space-y-4">
        <a class="block text-emerald-800 font-bold" href="<?= base_url('/') ?>">Beranda</a>
        <a class="block text-emerald-800" href="<?= base_url('tulisan') ?>">Tulisan</a>
        <a class="block text-emerald-800" href="<?= base_url('katalog-buku') ?>">Katalog Buku</a>
        <div class="space-y-2 pl-4">
            <p class="text-xs font-bold text-emerald-900 uppercase">Arsip</p>
            <a class="block text-emerald-800" href="<?= base_url('arsip/gambar') ?>">Galeri Gambar</a>
            <a class="block text-emerald-800" href="<?= base_url('arsip/video') ?>">Galeri Video</a>
            <a class="block text-emerald-800" href="<?= base_url('arsip/audio') ?>">Galeri Audio</a>
        </div>
    </div>
</nav>
