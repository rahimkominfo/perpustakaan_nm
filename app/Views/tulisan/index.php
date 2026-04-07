<?= $this->extend('layout/frontend') ?>

<?= $this->section('content') ?>
<main class="pt-32 pb-20 px-6 max-w-5xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="mb-8 flex items-center gap-2 text-label-md text-outline font-medium">
        <a class="hover:text-primary transition-colors" href="<?= base_url() ?>">Beranda</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-secondary">Tulisan</span>
    </nav>

    <!-- Page Header -->
    <header class="mb-12">
        <h1 class="text-5xl font-extrabold tracking-tight text-primary mb-4">Tulisan &amp; Artikel</h1>
        <div class="w-24 h-1.5 bg-secondary-container rounded-full"></div>
    </header>

    <!-- Search and Filter Section -->
    <section class="mb-16 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-8 relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input class="w-full pl-12 pr-4 py-4 bg-surface-container-low border-none focus:ring-1 focus:ring-secondary rounded-xl text-on-surface placeholder:text-outline/60" placeholder="Cari judul tulisan atau penulis..." type="text"/>
            </div>
            <div class="md:col-span-4">
                <div class="relative h-full">
                    <select class="w-full h-full px-4 py-4 bg-surface-container-low border-none focus:ring-1 focus:ring-secondary rounded-xl appearance-none text-on-surface-variant font-medium">
                        <option>Semua Kategori</option>
                        <option>Fiqih</option>
                        <option>Tafsir</option>
                        <option>Sirah</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-outline">expand_more</span>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-3 items-center">
            <button class="px-6 py-2 rounded-full bg-primary text-on-primary font-semibold text-sm transition-all shadow-lg shadow-primary/10">Semua</button>
            <button class="px-6 py-2 rounded-full bg-surface-container-high text-on-surface-variant font-semibold text-sm hover:bg-surface-container-highest transition-all">Artikel</button>
            <button class="px-6 py-2 rounded-full bg-surface-container-high text-on-surface-variant font-semibold text-sm hover:bg-surface-container-highest transition-all">PDF/Modul</button>
        </div>
    </section>

    <!-- Main Content: Article Cards -->
    <div class="space-y-8">
        <!-- Article Card 1 -->
        <article class="flex flex-col md:flex-row gap-8 p-6 bg-surface-container-lowest rounded-xl hover:bg-surface-bright transition-all group border border-outline-variant/10">
            <div class="w-full md:w-72 shrink-0 aspect-[4/3] rounded-lg overflow-hidden relative shadow-sm">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Interior of a beautiful mosque with warm sunlight streaming through geometric windows and traditional Islamic architectural details" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-h7Od7r6alOfHk88ZCKE0DQKhjSNWUQHzPxYuWtGnkQHo2zVyHNyDLufA7umvlqZQVXHOkqIQ6Efuq9AAHF02RoOS_X-L7E_2pxvpT1tCNO_2494Pxj-F86ioWUTcAKMb3IWLer1HYboWfCbHIyNiTOY2LwgdDIQSwiYxwmWbf85LD-UL_gXy55UshGTqbQTIjWCj6ev-Krz8nt_HKnQ2SP3l-u3BZR_ovLMZC8pOKP3vboPAmWo1WlNeAJaDxNpp7D8kEMD2SiJu"/>
                <div class="absolute top-4 left-4">
                    <span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">Fiqih</span>
                </div>
            </div>
            <div class="flex flex-col justify-between py-1">
                <div>
                    <div class="flex items-center gap-3 text-xs text-outline mb-3">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">person</span> Ust. Ahmad Fauzi</span>
                        <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">calendar_today</span> 12 Mar 2026</span>
                    </div>
                    <h2 class="text-2xl font-bold text-primary mb-3 group-hover:text-surface-tint transition-colors">Urgensi Memahami Thaharah dalam Ibadah Harian</h2>
                    <p class="text-on-surface-variant line-clamp-3 leading-relaxed mb-6">Penjelasan mendalam mengenai tata cara bersuci yang sering terabaikan namun krusial bagi keabsahan shalat. Artikel ini merujuk pada kitab-kitab klasik dengan bahasa yang kontemporer.</p>
                </div>
                <a class="inline-flex items-center gap-2 text-secondary font-bold hover:gap-4 transition-all w-fit" href="#">
                    Baca Selengkapnya
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        </article>

        <!-- Article Card 2 -->
        <article class="flex flex-col md:flex-row gap-8 p-6 bg-surface-container-lowest rounded-xl hover:bg-surface-bright transition-all group border border-outline-variant/10">
            <div class="w-full md:w-72 shrink-0 aspect-[4/3] rounded-lg overflow-hidden relative shadow-sm">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Close up of an open antique Quran with beautiful Arabic calligraphy on textured paper with shallow depth of field" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB5x7O7eCgWvLdr24VQWfakZtqewVGWNhD81IC3PHL6faTA0xOF7ORj5VoTAvLxL6MEzvHfG4C1bfbZi0kGJwMd6YnBwkwh_V7SJGbEFKYhn-S2yBxOKpBv3izfp2cN4QgCBJeRYYQhwmLI96o5DqmL2Ejc1FUWXBRrHeu5VTPXX_T4saMcuvhKbAjz4H0FfL2ggyCr35TcldyuAGdWTJeo1AHAhGOdfQqRmOGlRAzdYkZMOgQmf4EMwll8lHe1mkKGjATX_wz4H4W2"/>
                <div class="absolute top-4 left-4">
                    <span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">Tafsir</span>
                </div>
            </div>
            <div class="flex flex-col justify-between py-1">
                <div>
                    <div class="flex items-center gap-3 text-xs text-outline mb-3">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">person</span> Dr. Lukman Hakim</span>
                        <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">calendar_today</span> 10 Mar 2026</span>
                    </div>
                    <h2 class="text-2xl font-bold text-primary mb-3 group-hover:text-surface-tint transition-colors">Tadabbur Surah Al-Kahfi: Menemukan Cahaya di Tengah Fitnah</h2>
                    <p class="text-on-surface-variant line-clamp-3 leading-relaxed mb-6">Menggali hikmah dari kisah-kisah di dalam Surah Al-Kahfi dan bagaimana relevansinya dengan tantangan iman di era digital modern saat ini.</p>
                </div>
                <a class="inline-flex items-center gap-2 text-secondary font-bold hover:gap-4 transition-all w-fit" href="#">
                    Baca Selengkapnya
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        </article>

        <!-- Article Card 3 -->
        <article class="flex flex-col md:flex-row gap-8 p-6 bg-surface-container-lowest rounded-xl hover:bg-surface-bright transition-all group border border-outline-variant/10">
            <div class="w-full md:w-72 shrink-0 aspect-[4/3] rounded-lg overflow-hidden relative shadow-sm">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Atmospheric shot of traditional Islamic architecture silhouette against a vibrant sunset sky with deep oranges and purples" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCV2iEaP5LLMRA1fvppCEYEXQrCWdC0AREQqGLCNy8ZkTwY0hlp7hNJFtNc7AxZ3j3i5c3sEZtR6P73tYKNX-uvu6fXpARWKDlnYoh5pic6P7DfniOeveBIfAGbF2JebcdfE82miAG4qUiK9__pUR_YDEpb1tah0oPU5JpczWvg3mo4Zp6DTw6hAPls-Ug0hp5gfQcxmsJynUWTeUizMr8ywxfbtI6FufxkaulUmMujCM3IWksCxwaXleDvKck0Ufhk96q67hPTsXGT"/>
                <div class="absolute top-4 left-4">
                    <span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">Sirah</span>
                </div>
            </div>
            <div class="flex flex-col justify-between py-1">
                <div>
                    <div class="flex items-center gap-3 text-xs text-outline mb-3">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">person</span> Ust. Hidayatullah</span>
                        <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">calendar_today</span> 05 Mar 2026</span>
                    </div>
                    <h2 class="text-2xl font-bold text-primary mb-3 group-hover:text-surface-tint transition-colors">Strategi Diplomasi Rasulullah SAW: Belajar dari Perjanjian Hudaibiyah</h2>
                    <p class="text-on-surface-variant line-clamp-3 leading-relaxed mb-6">Sebuah analisis mendalam tentang kecerdasan politik dan kesabaran Rasulullah dalam menghadapi ketegangan di Makkah yang berujung pada kemenangan nyata.</p>
                </div>
                <a class="inline-flex items-center gap-2 text-secondary font-bold hover:gap-4 transition-all w-fit" href="#">
                    Baca Selengkapnya
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        </article>
    </div>

    <!-- Pagination -->
    <nav class="mt-20 flex justify-center items-center gap-2">
        <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant/30 text-outline hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined">chevron_left</span>
        </button>
        <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-bold shadow-md shadow-primary/20">1</button>
        <button class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-surface-container-low text-on-surface transition-colors">2</button>
        <button class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-surface-container-low text-on-surface transition-colors">3</button>
        <span class="px-2 text-outline">...</span>
        <button class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-surface-container-low text-on-surface transition-colors">10</button>
        <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant/30 text-outline hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined">chevron_right</span>
        </button>
    </nav>
</main>
<?= $this->endSection() ?>
