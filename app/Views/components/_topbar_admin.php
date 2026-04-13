<!-- Top App Bar -->
<header class="sticky top-0 z-40 w-full px-4 md:px-8 lg:px-12 py-4 flex justify-between items-center glass-effect bg-white/80 border-b border-emerald-100/10">
    <div class="flex items-center space-x-4 md:space-x-8">
        <!-- Hamburger Menu Button -->
        <button @click="sidebarOpen = true" class="lg:hidden text-emerald-900 focus:outline-none">
            <span class="material-symbols-outlined text-3xl">menu</span>
        </button>

        <h1 class="hidden sm:block text-xl lg:text-2xl font-extrabold tracking-tight text-emerald-900 font-heading truncate"><?= $title ?? 'Dashboard' ?></h1>
        
        <div class="relative w-40 md:w-64 lg:w-96">
            <span class="material-symbols-outlined absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm md:text-base">search</span>
            <input class="w-full pl-9 md:pl-12 pr-4 py-2 bg-emerald-50 border-none rounded-xl focus:ring-2 focus:ring-secondary/30 transition-all text-xs md:text-sm" placeholder="Cari..." type="text"/>
        </div>
    </div>
    <div class="flex items-center space-x-3 md:space-x-6">
        <button class="relative text-slate-500 hover:text-emerald-900 transition-colors">
            <span class="material-symbols-outlined text-xl md:text-2xl">notifications</span>
            <span class="absolute top-0 right-0 w-2 h-2 bg-secondary rounded-full"></span>
        </button>
        <div class="flex items-center space-x-3 pl-3 md:pl-6 border-l border-emerald-100/20">
            <div class="hidden md:block text-right">
                <p class="text-sm font-bold text-emerald-900">Admin Utama</p>
                <p class="text-xs text-slate-500">Super Admin</p>
            </div>
            <img alt="Admin Avatar" class="w-8 h-8 md:w-10 md:h-10 rounded-full object-cover border-2 border-secondary/20" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAnKXkevYsuZFGsT4jJbORJT6SI-KQUHTo2maegV3E0F89TEnmLhrqSI4ZKCIaHitk_hzuqKEy60tieB3ZfnknQHPCetA0AinsRYK_1XTH4EoU7J_S0Qt_qZHzSgoZfwBU0Q6dVsye1inF9YnErDUrluWykhxmaV7obI6vuleRXkLiIO6G7EpEKaN-d-BWIuc9gu2H1GUiPgTE-dNQb3MVip2dcNc95EYJdT_WJWwonF_VYe8e09bk-v0_AtnkIdfeQt3xh9rDBzzEI"/>
        </div>
    </div>
</header>
