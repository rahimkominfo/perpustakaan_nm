<!-- SideNavBar -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden" style="display: none;"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="h-screen w-64 fixed left-0 top-0 border-r border-emerald-100/20 bg-emerald-50 dark:bg-emerald-900/20 flex flex-col p-6 gap-4 z-50 transition-transform duration-300 ease-in-out">
    <div class="mb-8 flex items-center justify-between">
        <h2 class="text-lg font-bold text-emerald-800 dark:text-emerald-100 tracking-tight">Perpustakaan Masjid</h2>
        <button @click="sidebarOpen = false" class="lg:hidden text-emerald-800 dark:text-emerald-100">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <div class="mb-10 flex flex-col gap-1">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-primary-500 flex items-center justify-center text-white overflow-hidden">
                <img alt="User Profile Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDONPqvedzOQuV_JqqyguiaO7gpwlvGCBQKEJds3h37YkAUTzFt-mrjR8QbDNQOrrwJanp5vZ9bJE80Tl5yYCCJHltkq7M3Gf5GLzgVi4ljAAdDU-iqlGcpbEVlhdJzakPPFg9bfeuq4Po5zFIVqxFDgngTKPCUU8ttoWxvGW5GHzC-6dER9QTkBB6r72jQelksoDHEuB7Nt6ZHHGYpHFmqvI2moRZmAdASzoJ_p3zbP_clPdtPaDqIDNisd1VcTh0vrZOayZMMq7PR"/>
            </div>
            <div>
                <p class="text-sm font-semibold font-heading text-emerald-900 leading-none">Halo, Ahmad</p>
                <p class="text-[10px] text-emerald-700/70 font-label tracking-wider uppercase mt-1">Member Dashboard</p>
            </div>
        </div>
    </div>
    <nav class="flex-1 flex flex-col gap-2">
        <a class="<?= url_is('member/dashboard') ? 'bg-emerald-800 text-white shadow-lg shadow-emerald-900/20' : 'text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100/50' ?> rounded-md flex items-center gap-3 px-4 py-3 transition-transform duration-200" href="<?= base_url('member/dashboard') ?>">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-sm">Dashboard</span>
        </a>
        <a class="<?= url_is('member/tulisan') ? 'bg-emerald-800 text-white shadow-lg shadow-emerald-900/20' : 'text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100/50' ?> rounded-md flex items-center gap-3 px-4 py-3 transition-transform duration-200" href="<?= base_url('member/tulisan') ?>">
            <span class="material-symbols-outlined">edit_note</span>
            <span class="text-sm">Tulisan Saya</span>
        </a>
        <a class="<?= url_is('member/tulisan/create') ? 'bg-emerald-800 text-white shadow-lg shadow-emerald-900/20' : 'text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100/50' ?> rounded-md flex items-center gap-3 px-4 py-3 transition-transform duration-200" href="<?= base_url('member/tulisan/create') ?>">
            <span class="material-symbols-outlined">add_circle</span>
            <span class="text-sm">Buat Tulisan Baru</span>
        </a>
        <a class="<?= url_is('member/profil') ? 'bg-emerald-800 text-white shadow-lg shadow-emerald-900/20' : 'text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100/50' ?> rounded-md flex items-center gap-3 px-4 py-3 transition-transform duration-200" href="<?= base_url('member/profil') ?>">
            <span class="material-symbols-outlined">person</span>
            <span class="text-sm">Profil Saya</span>
        </a>
    </nav>
    <div class="mt-auto flex flex-col gap-2 border-t border-emerald-200/30 pt-4">
        <a class="text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100/50 flex items-center gap-3 px-4 py-3 hover:translate-x-1 transition-transform duration-200" href="<?= base_url('/') ?>">
            <span class="material-symbols-outlined">home</span>
            <span class="text-sm">Ke Halaman Utama</span>
        </a>
        <a class="text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100/50 flex items-center gap-3 px-4 py-3 hover:translate-x-1 transition-transform duration-200" href="<?= base_url('logout') ?>">
            <span class="material-symbols-outlined">logout</span>
            <span class="text-sm">Logout</span>
        </a>
    </div>
</aside>
