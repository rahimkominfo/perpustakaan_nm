<!-- Sidebar Navigation -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden" style="display: none;"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed left-0 top-0 h-screen w-72 bg-emerald-950 border-r border-emerald-800/30 shadow-2xl shadow-emerald-950/50 flex flex-col py-6 space-y-2 z-50 transition-transform duration-300 ease-in-out">
    <div class="px-8 mb-10 flex items-center justify-between">
        <a href="<?= base_url('/') ?>" class="flex items-center space-x-3 group">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center overflow-hidden transition-transform group-hover:scale-105">
                <img src="<?= base_url('assets/img/logo_masjid.jpeg') ?>" alt="Logo Masjid" class="w-full h-full object-cover">
            </div>
            <div>
                <h2 class="text-lg font-bold text-white leading-tight group-hover:text-emerald-300 transition-colors">Jami Nailul Maram</h2>
                <p class="text-xs text-emerald-300/60 uppercase tracking-widest font-semibold">Digital Archive Admin</p>
            </div>
        </a>
        <!-- Close button for mobile -->
        <button @click="sidebarOpen = false" class="lg:hidden text-emerald-300 hover:text-white">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto font-heading">
        <a class="flex items-center space-x-3 <?= url_is('admin/dashboard') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/dashboard') ?>">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-bold tracking-tight">Dashboard</span>
        </a>
        <a class="flex items-center space-x-3 <?= url_is('admin/moderasi') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/moderasi') ?>">
            <span class="material-symbols-outlined">gavel</span>
            <span class="font-bold tracking-tight">Moderasi</span>
        </a>
        <a class="flex items-center space-x-3 <?= url_is('admin/buku') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/buku') ?>">
            <span class="material-symbols-outlined">menu_book</span>
            <span class="font-bold tracking-tight">Katalog Buku</span>
        </a>
        <a class="flex items-center space-x-3 <?= url_is('admin/arsip/gambar') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/arsip/gambar') ?>">
            <span class="material-symbols-outlined">image</span>
            <span class="font-bold tracking-tight">Galeri Gambar</span>
        </a>
        <a class="flex items-center space-x-3 <?= url_is('admin/arsip/video') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/arsip/video') ?>">
            <span class="material-symbols-outlined">movie</span>
            <span class="font-bold tracking-tight">Galeri Video</span>
        </a>
        <a class="flex items-center space-x-3 <?= url_is('admin/arsip/audio') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/arsip/audio') ?>">
            <span class="material-symbols-outlined">audiotrack</span>
            <span class="font-bold tracking-tight">Galeri Audio</span>
        </a>
        <a class="flex items-center space-x-3 <?= url_is('admin/users') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/users') ?>">
            <span class="material-symbols-outlined">group</span>
            <span class="font-bold tracking-tight">Manajemen User</span>
        </a>
        <a class="flex items-center space-x-3 <?= url_is('admin/settings') ? 'bg-emerald-900 text-gold-500 rounded-lg ring-1 ring-gold-500/50 mx-4' : 'text-emerald-100/70 hover:text-white px-8 mx-2 hover:bg-emerald-900/50 hover:translate-x-1' ?> py-3 transition-all" href="<?= base_url('admin/settings') ?>">
            <span class="material-symbols-outlined">settings</span>
            <span class="font-bold tracking-tight">Pengaturan</span>
        </a>
    </nav>
    <div class="pt-6 border-t border-emerald-800/30 mx-4 space-y-1 font-heading">
        <a class="flex items-center space-x-3 text-emerald-100/70 hover:text-white px-8 py-3 transition-all" href="#">
            <span class="material-symbols-outlined">contact_support</span>
            <span class="font-bold tracking-tight">Support</span>
        </a>
        <a class="flex items-center space-x-3 text-red-500 px-8 py-3 transition-all hover:bg-red-500/10 rounded-lg" href="<?= base_url('logout') ?>">
            <span class="material-symbols-outlined">logout</span>
            <span class="font-bold tracking-tight">Logout</span>
        </a>
    </div>
</aside>
