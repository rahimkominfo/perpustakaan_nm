<?= $this->extend('layout/frontend') ?>

<?= $this->section('content') ?>
<main class="pt-32 pb-20 px-6 md:px-12 max-w-7xl mx-auto min-h-screen">
    <!-- Breadcrumb & Title Section -->
    <div class="mb-12 relative">
        <div class="absolute -left-12 top-0 w-24 h-24 custom-pattern pointer-events-none"></div>
        <nav aria-label="Breadcrumb" class="flex mb-4 text-xs font-label text-outline uppercase tracking-widest">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="hover:text-primary transition-colors" href="<?= base_url() ?>">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-[10px] mx-1">chevron_right</span>
                        <span class="text-on-surface font-semibold">Katalog Buku</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl md:text-6xl font-extrabold text-primary tracking-tight mb-4 leading-tight">Katalog Perpustakaan Fisik</h1>
        <p class="text-on-surface-variant max-w-2xl font-body leading-relaxed opacity-80">
            Telusuri koleksi fisik perpustakaan Masjid Jami Nailul Maram. Dari literatur klasik Islam hingga karya kontemporer, tersedia untuk dipelajari di tempat maupun dipinjam.
        </p>
    </div>

    <!-- Filters Section -->
    <section class="mb-12 flex flex-col lg:flex-row gap-6 items-end lg:items-center justify-between">
        <div class="w-full lg:w-1/2 flex flex-col gap-2">
            <label class="text-[10px] uppercase tracking-widest font-bold text-secondary font-label">Pencarian Koleksi</label>
            <div class="relative group">
                <input class="w-full bg-surface-container-low border-b-2 border-outline-variant focus:border-secondary transition-all outline-none py-4 px-12 font-body text-lg" placeholder="Judul, Penulis, atau ISBN..." type="text"/>
                <span class="material-symbols-outlined absolute left-2 top-1/2 -translate-y-1/2 text-primary/40">search</span>
            </div>
        </div>
        <div class="flex gap-4 w-full lg:w-auto">
            <div class="flex-1 lg:flex-initial">
                <label class="block text-[10px] uppercase tracking-widest font-bold text-secondary font-label mb-2">Status Ketersediaan</label>
                <div class="flex bg-surface-container p-1 rounded-xl">
                    <button class="px-6 py-2 rounded-lg text-sm font-semibold bg-white text-primary shadow-sm">Semua</button>
                    <button class="px-6 py-2 rounded-lg text-sm font-medium text-on-surface-variant hover:text-primary transition-colors">Tersedia</button>
                    <button class="px-6 py-2 rounded-lg text-sm font-medium text-on-surface-variant hover:text-primary transition-colors">Dipinjam</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Book Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">
        <!-- Book Card 1 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="elegant dark book cover with gold arabic calligraphy and intricate geometric patterns on high quality paper texture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZVxALPdpIhiUo2IqczV5kFI7GWAfN39RI-l72KpUVVkWeUQOrTny1aFrifMBA9bp3cMeaIIv-D7aWmlpjvVApEVF_Fzj1OBhlyQvG4WcnKk7fw_z4T-HenORjWJQjapCgwp5w8-g49WQVfdgkp6z_1nGs0qpwQAI-GVmIGCtFhrtodkcw5LGpudthW68xIn3S7mvo01U0i7UjiM8rzMFClZf-MEVXc1K1sqTpnyMuP5LVRByS_j9QHvydMeYYlu5EnLv96MwwjYmg"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Sejarah Islam</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Sirah Nabawiyah: Analisis Ilmiah Manhaj Dakwah</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Syaikh Ramadhan Al-Buthi</p>
            </div>
        </div>

        <!-- Book Card 2 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="classic blue library book cover with minimalist typography and silver foil details soft library lighting background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDUXVF9mDTEzxvVVgAB8C1Yq1XSJSUIn1zNFWfLfh_7LD-XyrQecUQfMOoCZ9V0My7vN5Qb7UjwBOdi6EROv40hj33L3D18St7w7BMwO1H0VKMmwcLJjTGP9TM36Y9KneO4ppwX9IhtMTu6Ta6z-g5EIpLIitFifnhT4yogB7-C4SVBrAq2JVjEEs5urcD3BcpqdSsb42FiLnYVGhmPL7tn1ryLctAqlLAdWQXw86G1KVCY2rk-nc_Y_nkvPQL2EDX0Nb7RfANuD4Yq"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Dipinjam
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Filsafat</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Tahafut al-Falasifah (Kerancuan Para Filosof)</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Imam Al-Ghazali</p>
            </div>
        </div>

        <!-- Book Card 3 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="vintage green book cover with weathered leather texture and embossed gold emblems scholarly atmosphere" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBegd2pugQbcPvjjRy8GepVKb2JqHM_074sji_KTLzv4Q_6mpdttF8eetJZn1R9m4gSI2rdkhQ5lqgqa2lV6c5xNYxKHDQI2yHoVuKkg9LLtJlNpnptUqOh8oN1RiBBfF25v9ccdg7S1bair6FyUAKQh425maItqTHI3jddOg4c41q17IF9o4rd0IcGTYyJpd8kjCPZ9hu6qhZwWSjeGe_iBXByA0jX3DBtFixjV88YJ-5OGmMiswhyC-pWnzgef6HkqhPMpNspphWd"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Adab &amp; Akhlak</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Ringkasan Ihya Ulumuddin</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Imam Al-Ghazali</p>
            </div>
        </div>

        <!-- Book Card 4 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="modern minimalist white book cover with emerald green abstract graphics and clean serif typography professional look" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAA42lOiSfq4z5NbJd_GLFm0FACsNJ1dZRyDBovXH53Achu_hVd9F4yvuVkSzxf60FYV_-zRKdT0TA2j6CubVWkUyJtbUDdCus3g0qd7alpgTop8c4-SYcXOf5JfkxB-_YaoyvglvkNr-TX8QZw75Glo2VwMCnfMaRTr5rTAgqvc5mqUjcGRXQE-qZMJi_yr15fbGaj-3mElV03iqPJqac1PccHnkzD2eYYa3Lrz8RTORYyMh3JsTnvZn_1I6-PkKfZQXFAGTzdhNBy"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Rusak
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Ekonomi Syariah</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Pengantar Ekonomi Islam Kontemporer</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Dr. Mustafa Anas</p>
            </div>
        </div>

        <!-- Book Card 5 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="rich maroon book cover with ornate cream patterns and bold scholarly title in classical font" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCal1h57ydeg05ypolvmj2faT-Z9MnttGotf5jZhDmGGaUQAR7ajnRiRcvEgfb2SMVbmNKeK7WgT5tmujad2Mo7GzM6Su0WzjHfW8yfR0FgbyQL_dyE_6nmv0Ow-5ZrUrRzIFXcaMCD2q61I_5XAMfZ1DVzhM9clgaoZmMJ82ozXQPO2PpbUJ62YWwqKdjqSytoLui4gnXT8D5pTf40in0fE_BpPKT4EVUmXLW5V4uqtFFuTwcKXRZ9h7w83ukDGXXgUMAnqhsKQ3eJ"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Tafsir</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Tafsir Al-Azhar Jilid 1</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Buya Hamka</p>
            </div>
        </div>

        <!-- Book Card 6 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="earthy terracotta book cover with hand-drawn botanical illustrations and elegant handwritten title font" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBSjAfnTWR4aByRWxVDRM9kwKt1UGiJwT0MJlcS0auFu_8gM70pwTIZMv8tQtASMPKLuF2YxsbCSYHRs8WSpHqvx8ViKSZCIy7oajgzjkwJ8FrsgThizR7WYA5ow_bbYhFij7Q7m-jCh1iuqRNtUZG8WceYivL4WhXtbqcVegVvZyreSA_nhO2uh6aCEZHWLtin4SLwWkaKKFOmBHGfJseHYjb2J7vHkja9ufJGlvfTicEzsJNr_yjBNLpiZ58-213g8n6e5HzRYaRJ"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Dipinjam
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Psikologi</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Penyucian Jiwa: Tazkiyatun Nafs</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Ibnu Qayyim Al-Jauziyyah</p>
            </div>
        </div>

        <!-- Book Card 7 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="dark forest green book cover with gold foil line art depicting an open window and geometric shapes" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJoUrXmYuqF3AXUe6jYwtZJeaaxTdQuH2K8Y5TZWs3P5nIXNTTsVTZ-qUXqMFQ9EDSZS-GLhLUt5IRpGJMuQxJKQvjEOuUwqpEhylQfr8piBirgth7ucbprCfDKdmDYNN_BVDWrRs53mDDNrlBzOqNhDLEzqbiFItC3LvKeFLyW6JnRb0YfRJLDYaa2LAcEH8xAGs_Z7CwXuutskI7KoW45Rvw9PQBb7l7z0oIGjgg02lmyYbNziYNLhJu8Gw0iSdysP__ExxfDhYx"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Fikih</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Fikih Empat Madzhab Terjemahan Lengkap</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Syaikh Abdurrahman Al-Juzairi</p>
            </div>
        </div>

        <!-- Book Card 8 -->
        <div class="group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/5">
            <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-high">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="charcoal grey book cover with modern silver text and architectural diagrams of mosque structures" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfqywrjSg-uvwVH9zGwTnGLEbzwUudLwdgJMd76a2TCa9adPRWzn6cYylh4_RfJmWrAK_FfjUN0f4A9jHYN6hdqvuvZudxtYGYQO7lyIL2r10BTinR1Es7yUAVr33MA4XXFzbG2YuWxYVH2jB4qelbj3CzlpLb6sw1PS8xmDK9fL-DFbRDdwWKhpjw3BP6NLhvdEOJXx4pctdwOVztFzYf3zAfeZVWKddbcJwxB37pTeuNo136o5u8oCiu-ifoW1JwPVYCo0XufKzs"/>
                <div class="absolute top-4 right-4">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                    </span>
                </div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <span class="text-[10px] text-secondary font-bold uppercase tracking-tighter mb-1">Arsitektur</span>
                <h3 class="text-lg font-bold text-primary leading-tight mb-2 line-clamp-2">Estetika Masjid: Harmoni Spiritual dalam Desain</h3>
                <p class="text-sm text-on-surface-variant font-medium mt-auto italic">Prof. Ahmad Malik</p>
            </div>
        </div>
    </section>

    <!-- Pagination Section -->
    <section class="mt-20 flex flex-col items-center gap-6">
        <div class="flex items-center gap-2">
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-all">
                <span class="material-symbols-outlined text-sm">chevron_left</span>
            </button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-bold shadow-lg shadow-primary/20">1</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-all">2</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-all">3</button>
            <span class="px-2 text-outline-variant">...</span>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-all">12</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-all">
                <span class="material-symbols-outlined text-sm">chevron_right</span>
            </button>
        </div>
        <p class="text-[10px] font-label text-outline uppercase tracking-widest">Menampilkan 1-8 dari 94 Koleksi</p>
    </section>
</main>
<?= $this->endSection() ?>
