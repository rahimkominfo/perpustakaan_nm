<?= $this->extend('layout/frontend') ?>

<?= $this->section('content') ?>
    <!-- Hero Section -->
    <header class="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-secondary-fixed/30 to-primary/5 -z-10"></div>
        <div class="absolute inset-0 islamic-pattern opacity-10 -z-10"></div>
        <div class="max-w-7xl mx-auto px-8 text-center">
            <h1 class="font-headline text-5xl md:text-7xl font-extrabold tracking-tight text-primary mb-4">
                Perpustakaan Digital &amp; <br/>Ruang Arsip Terpadu
            </h1>
            <p class="font-headline text-2xl md:text-3xl font-semibold text-secondary mb-12">
                Masjid Jami Nailul Maram
            </p>
            <div class="max-w-2xl mx-auto flex flex-col md:flex-row gap-4 justify-center items-center">
                <button class="w-full md:w-auto px-8 py-4 bg-primary text-on-primary rounded-xl font-bold shadow-xl shadow-primary/20 hover:translate-y-[-2px] transition-transform">
                    Jelajahi Koleksi
                </button>
                <button class="w-full md:w-auto px-8 py-4 bg-white border border-outline-variant/30 text-primary rounded-xl font-bold hover:bg-surface-container-low transition-colors">
                    Mulai Berkontribusi
                </button>
            </div>
        </div>
    </header>

    <!-- Statistik Ringkas -->
    <section class="max-w-7xl mx-auto px-8 -mt-10 mb-24 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-surface-container-lowest p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
                <span class="block text-4xl font-extrabold text-primary mb-2">120</span>
                <span class="text-sm font-semibold text-secondary tracking-widest uppercase">Buku</span>
            </div>
            <div class="bg-surface-container-lowest p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
                <span class="block text-4xl font-extrabold text-primary mb-2">85</span>
                <span class="text-sm font-semibold text-secondary tracking-widest uppercase">Tulisan</span>
            </div>
            <div class="bg-surface-container-lowest p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
                <span class="block text-4xl font-extrabold text-primary mb-2">45</span>
                <span class="text-sm font-semibold text-secondary tracking-widest uppercase">Video</span>
            </div>
            <div class="bg-surface-container-lowest p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
                <span class="block text-4xl font-extrabold text-primary mb-2">30</span>
                <span class="text-sm font-semibold text-secondary tracking-widest uppercase">Audio</span>
            </div>
        </div>
    </section>

    <!-- Tulisan Terbaru -->
    <section class="max-w-7xl mx-auto px-8 mb-32">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="font-headline text-3xl font-bold text-primary mb-2">Tulisan Terbaru</h2>
                <div class="h-1 w-20 bg-secondary-container"></div>
            </div>
            <a class="text-primary font-semibold hover:underline underline-offset-8" href="#">Lihat Semua Tulisan</a>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Article Card 1 -->
            <article class="group bg-surface-container-lowest rounded-xl overflow-hidden hover:translate-y-[-4px] transition-all duration-300">
                <img class="w-full h-48 object-cover" data-alt="ancient manuscript close up on dark wooden table with soft candle light" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbMIAU9_yHsu0oWul_wtUUUIK3AYGfvKvRhSCKCSUgRZ3nzmeF2Vcczewiu8s1jVLJGA0YUiyGVNStlHSh0KrcjDzohJ7YrDeJ2YKyJFg72R7kQuS7BwLUTsKAM7RnHwrhp6BL6zUbj-YtBP9Rm_DCJFWA7rwbQ4EcRk-e0L_soHAfQWQoCCVY2VR9TaLggvhFYuVClZ8Qsg2evab9mDkEIzd7FK2ebsQ7dQrGFL1V61ZRlwn9U8Qo3be8UNh1Rz5CPwvdHb9jWiB1"/>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4 text-xs font-semibold text-outline">
                        <span>12 Okt 2024</span>
                        <span>•</span>
                        <span>Ust. Ahmad Fauzi</span>
                    </div>
                    <h3 class="font-headline text-xl font-bold text-primary mb-3 group-hover:text-secondary transition-colors line-clamp-2">Memahami Maqasid Syariah dalam Kehidupan Modern</h3>
                    <p class="text-on-surface-variant text-sm line-clamp-3 mb-6 leading-relaxed">Pentingnya mengontekstualisasikan nilai-nilai syariah di tengah gempuran teknologi dan perubahan sosial budaya...</p>
                    <button class="text-primary font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all">
                        Baca Selengkapnya <span class="material-symbols-outlined text-sm" data-icon="arrow_forward">arrow_forward</span>
                    </button>
                </div>
            </article>
            <!-- Article Card 2 -->
            <article class="group bg-surface-container-lowest rounded-xl overflow-hidden hover:translate-y-[-4px] transition-all duration-300">
                <img class="w-full h-48 object-cover" data-alt="interior of a beautiful modern mosque with soft green carpets and warm ambient lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA6Pcrpkimf8YGf7j82VHRjwwyP1v2BJAeV_b8VX0NTicTHJVww6kKzJNlcgLlP8qYD2BgTXstwVxYNdUL0zeMw4FEFwK-EkyR3yk4OfUe4O_Dk-qgSl8lrAwZn_1Sf1dLeGXiZyRft4yi7XWZNZSwkluPpoqrFGOgVNJpy2RMtd2Pv-iMTX1PFZhxDlQnYWrg29Lnp_FRy6f9_cM2YZHSBNwkI0sNJIhjST-29MiUuNjZYkR27-HziUvz2gg2wYCck6kioENGqKaxo"/>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4 text-xs font-semibold text-outline">
                        <span>08 Okt 2024</span>
                        <span>•</span>
                        <span>Tim Redaksi</span>
                    </div>
                    <h3 class="font-headline text-xl font-bold text-primary mb-3 group-hover:text-secondary transition-colors line-clamp-2">Sejarah Perkembangan Masjid di Nusantara</h3>
                    <p class="text-on-surface-variant text-sm line-clamp-3 mb-6 leading-relaxed">Menelusuri jejak arsitektur dan peran sosial masjid dari masa Kesultanan hingga era kemerdekaan Indonesia...</p>
                    <button class="text-primary font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all">
                        Baca Selengkapnya <span class="material-symbols-outlined text-sm" data-icon="arrow_forward">arrow_forward</span>
                    </button>
                </div>
            </article>
            <!-- Article Card 3 -->
            <article class="group bg-surface-container-lowest rounded-xl overflow-hidden hover:translate-y-[-4px] transition-all duration-300">
                <img class="w-full h-48 object-cover" data-alt="piles of vintage books in a library with soft dust motes dancing in sunlight beams" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBf1WcCyKUlP7arVlkZ3_4f6fyVzwKoP-gx890Zf0WdYeyAPNItNngwP-m1n-u_mhlWKSL2oeQqdSKZU6H4N1lh0bEJ5TmDEaGxRxFfAAbBvI_KMm1XHLwxTwKaMgxbVXK9_YI7yULXN2AvoFhMV2IYUKnTMFJ1UDdgTZBKoo2oInUkEOu-eLJMZm4S2JWZmmjYxCuo3LmMISIXJ8XfPZ4Gdmc5VK7sKLjTjnDU7CaCHwbcMnBVGHpV2PXT61X_dh7MgrD2dhBx8rNy"/>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4 text-xs font-semibold text-outline">
                        <span>05 Okt 2024</span>
                        <span>•</span>
                        <span>Dr. Lukman Hakim</span>
                    </div>
                    <h3 class="font-headline text-xl font-bold text-primary mb-3 group-hover:text-secondary transition-colors line-clamp-2">Adab Menuntut Ilmu dalam Tradisi Islam Klasik</h3>
                    <p class="text-on-surface-variant text-sm line-clamp-3 mb-6 leading-relaxed">Mengambil hikmah dari para ulama terdahulu tentang bagaimana menyucikan niat dan menghormati guru dalam belajar...</p>
                    <button class="text-primary font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all">
                        Baca Selengkapnya <span class="material-symbols-outlined text-sm" data-icon="arrow_forward">arrow_forward</span>
                    </button>
                </div>
            </article>
        </div>
    </section>

    <!-- Katalog Buku Terbaru -->
    <section class="bg-surface-container-low py-24 mb-32">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="font-headline text-3xl font-bold text-primary mb-2">Katalog Buku Terbaru</h2>
                    <p class="text-on-surface-variant">Koleksi pustaka pilihan untuk memperdalam wawasan keislaman.</p>
                </div>
                <button class="p-3 rounded-full bg-white shadow-sm hover:shadow-md transition-shadow">
                    <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
                </button>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Book Card 1 -->
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-lg shadow-emerald-900/5 group">
                    <div class="relative mb-4 overflow-hidden rounded-lg">
                        <img class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition-transform duration-500" data-alt="green book cover with gold arabic calligraphy ornament design" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJ1Cn5zf8N7rf2AB0DV4vRiFDMn55kiDTXC81ZgYHW9mQdjyJWjILeNU_D9EZvKFNQcToow2AX-vQyYLocUF9BqBpBrLX3D8LjbdQhcOsvJhTNKbtFpMuWMJF2XUv90kzLpjzbbm6aRB6MQ3yCnGGkmPm2MPDJRA6Uj11RfL5NsvBUhKdmFNISJHXlapuRKmeYVgXCQLX9-jPAJS4FIK-UZTsQS9g9XkGcvMj1yn8XejUsfB2uLWcPeM2NH1HyKn4mwU8QaS6VxBgI"/>
                        <span class="absolute top-2 right-2 bg-primary text-on-primary text-[10px] px-2 py-1 rounded-full font-bold uppercase tracking-tighter">Tersedia</span>
                    </div>
                    <h4 class="font-headline font-bold text-primary mb-1 truncate">Fiqh Ibadah Praktis</h4>
                    <p class="text-xs text-outline font-medium">Syaikh Dr. Shalih al-Fauzan</p>
                </div>
                <!-- Book Card 2 -->
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-lg shadow-emerald-900/5 group">
                    <div class="relative mb-4 overflow-hidden rounded-lg">
                        <img class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition-transform duration-500" data-alt="minimalist white book cover with geometric islamic pattern and elegant typography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDodynVN0gLz9aHlyVas_piglx957ehzSU_yLQFwQTsxpzdOmWuE8In5TjTJ3Ux7mRq5drbM1ACGwGSJS5uSP1zEWopyKoQuO0adJP2K-p-Hh6zzSzYIIW9b403SQ37IjMLlVMZn48vT65mbIf6XnN4aEaDCUZsYtO3HEBViqq8QVWRR_kVCgEV6FqSFzgqlPAQ3Rk9gPuAaClrIwG02j3tfk5KlLo20fyWc8FCY4cxYfl1gFISCQ1qHVCPxu_59nzv5t35h4PcjEml"/>
                        <span class="absolute top-2 right-2 bg-secondary text-on-secondary text-[10px] px-2 py-1 rounded-full font-bold uppercase tracking-tighter">Dipinjam</span>
                    </div>
                    <h4 class="font-headline font-bold text-primary mb-1 truncate">Pilar Cahaya Iman</h4>
                    <p class="text-xs text-outline font-medium">Ust. Bachtiar Nasir</p>
                </div>
                <!-- Book Card 3 -->
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-lg shadow-emerald-900/5 group">
                    <div class="relative mb-4 overflow-hidden rounded-lg">
                        <img class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition-transform duration-500" data-alt="deep teal book cover with embossed gold title and traditional motifs" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD9SMIHtR0sgMaXjb8cAmiXYE3JTqzgandkrCeYieCttUbn2mXJdLTS1vL5Ku-bXdtj_BQsQTdl4tqjtwIRy-9SEbDa510aLrYN0mUPkJDV9vbwCN90dUiPoLqmYUewym3GQfSumYoUnbe9uIOJVgIBdQTXMweeEfGLa5cI_NpAGRFNCAHkEd3jV0ztLQwj6FF0HLrbuf3RbtgfTO_jVh7tMBx4VZtvRueYgzgGQfJJuxjdSc00fmG2s4hcOZkFE84cmjkLr-xAERs-"/>
                        <span class="absolute top-2 right-2 bg-primary text-on-primary text-[10px] px-2 py-1 rounded-full font-bold uppercase tracking-tighter">Tersedia</span>
                    </div>
                    <h4 class="font-headline font-bold text-primary mb-1 truncate">Tafsir Jalalain (Jilid 1)</h4>
                    <p class="text-xs text-outline font-medium">Imam Jalaluddin as-Suyuthi</p>
                </div>
                <!-- Book Card 4 -->
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-lg shadow-emerald-900/5 group">
                    <div class="relative mb-4 overflow-hidden rounded-lg">
                        <img class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition-transform duration-500" data-alt="cream colored book cover with subtle leaf patterns and elegant serif font" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDh77cxsUpMf0PSJ6l8uOl3qfUBwnyNH3_kJwcEZ0Qiqo0BKn1gcG0VQXQRGtI2poo92NpKUlHXhYwluQxIHC0wyNWID1K00S0KMhC6XHQBbsIFbPivWh8t2ZPBcmVSrPr0Xag-KtHlF6k7ldVhDmuoCybYzLsnb7Qorwa0GcLg2cQFHeayHYNXmACZ8n3tnJX44pfG56SxmJfeo7qif6ChPVhnV3p2VxGQ70Bhxnnj5541ItjQJ7QkDUfr8prR9Q3qYyXEHKr1vx7U"/>
                        <span class="absolute top-2 right-2 bg-primary text-on-primary text-[10px] px-2 py-1 rounded-full font-bold uppercase tracking-tighter">Tersedia</span>
                    </div>
                    <h4 class="font-headline font-bold text-primary mb-1 truncate">Adab al-Mufrad</h4>
                    <p class="text-xs text-outline font-medium">Imam al-Bukhari</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Arsip Media Terbaru (Tabs) -->
    <section class="max-w-7xl mx-auto px-8 mb-40">
        <div class="text-center mb-16">
            <h2 class="font-headline text-4xl font-bold text-primary mb-4">Arsip Digital Terbaru</h2>
            <div class="flex justify-center gap-4 border-b border-outline-variant/20 max-w-md mx-auto">
                <button class="px-8 py-4 text-secondary font-bold border-b-2 border-secondary transition-all">Video</button>
                <button class="px-8 py-4 text-outline hover:text-primary font-semibold transition-all">Audio</button>
                <button class="px-8 py-4 text-outline hover:text-primary font-semibold transition-all">Gambar</button>
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Media Card 1 -->
            <div class="relative group cursor-pointer overflow-hidden rounded-xl">
                <img class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700" data-alt="video thumbnail of a peaceful mosque courtyard at dawn with professional lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7IJUEJOw5X3E2nHBy4SCXFObyI6WFmvxTaWitHP-46X6JAvNmwcP482S4D_7fc4oWqt-HkaJ-0e7vu27iovNLr-aRr-w5EUwk3RfGFWe54dHyh0Wl87UXpvN3rP-Y8rqRSjZpkQ4mlLoyy_Z-7WKlj76QTCDLO_zhck6w9QqrzYIwed-rxCb_aqxWwvZsNgKi506JjLjtvIFJllshG8QImJ4fPVlgUANos6uYBnRS777cJUX71U7up8Yzn4g4B_KsRP2pmp89SeCP"/>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-white text-4xl" data-icon="play_arrow" data-weight="fill">play_arrow</span>
                    </div>
                </div>
                <div class="absolute bottom-6 left-6 right-6">
                    <span class="text-secondary-container text-xs font-bold uppercase mb-1 block">Kajian Rutin</span>
                    <h4 class="text-white font-headline font-bold text-lg">Indahnya Akhlak Rasulullah</h4>
                </div>
            </div>
            <!-- Media Card 2 -->
            <div class="relative group cursor-pointer overflow-hidden rounded-xl">
                <img class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700" data-alt="video thumbnail of an imam delivering a sermon in a grand prayer hall" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB21Tz-apNnXXi1-BkRKtT54FmgiZbFCY1v2-oykPIld59XMQkVTckk5zVdfrAMXdGZ2XNwbI_2NZYuCxxCNGhkpJGDt128vYmlTZUCr6m_tp_td3dziAFwkPYzY-m2Fk_zsovbr4VXrq5Kog8xNUMGg1C7s7CNoeLXHRCfEjk3kw683doqC6E_gQJfedbpai6iyRHXIvPr90zj9e_pY1oACowdDMiSOv-7UQIvselITNCsqbL0duwUV6r72fcQ6l8ZH7ZYLwJZBzxp"/>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-white text-4xl" data-icon="play_arrow" data-weight="fill">play_arrow</span>
                    </div>
                </div>
                <div class="absolute bottom-6 left-6 right-6">
                    <span class="text-secondary-container text-xs font-bold uppercase mb-1 block">Dokumentasi</span>
                    <h4 class="text-white font-headline font-bold text-lg">Khutbah Idul Fitri 1445H</h4>
                </div>
            </div>
            <!-- Media Card 3 -->
            <div class="relative group cursor-pointer overflow-hidden rounded-xl">
                <img class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700" data-alt="video thumbnail of young students reading quran in a bright airy classroom" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAz5WUV6fEUjo4YpCvaWMpi7qB_03esClS9MlbWMKF6TJEHmCR9YXFs1k2Ysd70bQXULtxwe2EbY_aTG7hdDwC79Oq-yZeTqsK2M33RvRh_lOoyQQTF3rikr9G9kbD0qGQnirisUr_GCSEMhf28vV_SgmS05FOGMfdd3zAHrLsYZH6GmhAJlP_thknK1qTn0t1ENog-eDDm6ZGBMbBVfFPXc6FV6MJUGKg45haDWcNAeSwrBAdA_w97iWguvYCeV1lndikFzzhGMgPt"/>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-white text-4xl" data-icon="play_arrow" data-weight="fill">play_arrow</span>
                    </div>
                </div>
                <div class="absolute bottom-6 left-6 right-6">
                    <span class="text-secondary-container text-xs font-bold uppercase mb-1 block">Event</span>
                    <h4 class="text-white font-headline font-bold text-lg">Wisuda Tahfidz Quran 2024</h4>
                </div>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>
