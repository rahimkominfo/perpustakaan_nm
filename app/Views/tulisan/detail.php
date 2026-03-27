<?= $this->extend('layout/frontend') ?>

<?= $this->section('content') ?>
<main class="pt-32 pb-20 px-6 max-w-7xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="mb-12 flex items-center gap-2 text-sm font-label text-on-surface-variant">
        <a class="hover:text-primary transition-colors" href="<?= base_url() ?>">Beranda</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="<?= base_url('tulisan') ?>">Tulisan</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-primary font-semibold truncate max-w-[200px] md:max-w-none">Urgensi Memahami Thaharah...</span>
    </nav>

    <div class="lg:grid lg:grid-cols-[1fr_320px] gap-16 items-start">
        <!-- Main Content Column -->
        <article>
            <header class="mb-10">
                <h1 class="font-headline text-4xl md:text-5xl font-extrabold text-primary leading-tight mb-8 tracking-tight">
                    Urgensi Memahami Thaharah dalam Ibadah Harian
                </h1>
                <div class="flex flex-wrap items-center gap-6 text-on-surface-variant border-y border-outline-variant/15 py-6">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">person</span>
                        <span class="font-semibold text-on-surface">Ust. Ahmad Fauzi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">calendar_today</span>
                        <span>12 Mar 2026</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">category</span>
                        <span class="bg-secondary/10 text-secondary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Fiqih</span>
                    </div>
                </div>
            </header>

            <div class="mb-12 rounded-xl overflow-hidden editorial-shadow bg-surface-container-low">
                <img alt="Interior view of a majestic mosque with intricate patterns and soft sunlight filtering through domes" class="w-full h-[500px] object-cover" data-alt="cinematic wide shot of a serene mosque interior with intricate geometric patterns on marble walls and golden sunlight beams" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDASSisvxbWN4lgT73f4sV6FxlyVM3qK38ZVyGpWVFBBGlPzptwfH-kOYeGoxROgrAIWIdpW_xwRbOCHk6yzSdY4_Q01KAm8IenUvorCUOmbV4cVXCE4KNTCR0f4mFRBMZ9gAyCa8-K6Tpif0jMVWVDwZc_KFQBEKWmdXnllzkFEQI1U7Q1McEd_tiyWj1HZoJkl8UT-NOlFIhAkGzaJ-vVOtTKAHRY8S3gajbKUmGMus4bNFkUAX7dDVMtwgut956fex01sQ5TlbjH"/>
            </div>

            <div class="prose prose-emerald prose-lg max-w-none font-body text-on-surface leading-relaxed">
                <p class="text-xl leading-relaxed text-on-surface/90 italic border-l-4 border-secondary pl-6 mb-10">
                    Thaharah bukan sekadar aktivitas fisik membasuh anggota tubuh dengan air, melainkan sebuah gerbang spiritual yang menentukan kualitas perjumpaan seorang hamba dengan Sang Khalik dalam setiap sujudnya.
                </p>
                <p>Dalam syariat Islam, kedudukan thaharah (bersuci) menempati posisi yang sangat sentral. Ia bukan hanya prasyarat sahnya shalat, namun merupakan cerminan dari kebersihan batin seorang Muslim. Rasulullah SAW bersabda, "Kesucian itu adalah setengah dari iman." Hadits ini menegaskan bahwa integritas keimanan seseorang tidaklah sempurna tanpa perhatian yang mendalam terhadap aspek kesucian.</p>

                <h2 class="font-headline text-2xl font-bold text-primary mt-12 mb-6">Dimensi Fiqih Thaharah</h2>
                <p>Secara teknis, thaharah mencakup pembersihan diri dari hadats besar dan kecil, serta penghilangan najis yang menempel pada badan, pakaian, maupun tempat ibadah. Seringkali, kesalahan-kesalahan kecil dalam berwudhu atau mandi wajib diabaikan, padahal hal tersebut berimplikasi langsung pada keabsahan ibadah utama kita.</p>
                
                <ul>
                    <li><strong>Wudhu yang Sempurna:</strong> Memastikan air mengalir ke seluruh anggota wudhu tanpa terhalang lapisan kosmetik atau kotoran.</li>
                    <li><strong>Pemahaman Najis:</strong> Membedakan antara najis mukhaffafah, mutawassithah, dan mughalladhah beserta cara pensuciannya masing-masing.</li>
                    <li><strong>Tayamum:</strong> Solusi alternatif saat air tidak tersedia atau kondisi kesehatan tidak memungkinkan penggunaan air.</li>
                </ul>

                <blockquote class="bg-surface-container-low p-8 rounded-lg border-l-8 border-primary-container not-italic my-12">
                    <p class="text-primary font-headline text-lg font-semibold leading-relaxed">
                        "Barangsiapa yang berwudhu dengan sebaik-baik wudhu, maka keluarlah dosa-dosanya dari bawah kuku-kukunya."
                    </p>
                    <footer class="mt-4 text-sm font-bold text-secondary uppercase tracking-widest">— HR. Muslim</footer>
                </blockquote>

                <h2 class="font-headline text-2xl font-bold text-primary mt-12 mb-6">Aplikasi dalam Kehidupan Modern</h2>
                <p>Di era modern, tantangan thaharah muncul dalam bentuk yang lebih kompleks, mulai dari penggunaan air daur ulang hingga penggunaan bahan-bahan kimia dalam produk perawatan tubuh. Oleh karena itu, literasi fiqih thaharah menjadi sangat krusial agar umat tetap berada pada jalur syariat yang lurus.</p>
            </div>

            <!-- PDF Section -->
            <section class="mt-20 p-8 rounded-xl bg-emerald-950 text-white flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 bg-emerald-800 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-4xl text-amber-400">picture_as_pdf</span>
                    </div>
                    <div>
                        <h3 class="font-headline text-xl font-bold mb-1">Preview Salinan Digital</h3>
                        <p class="text-emerald-200/70 text-sm">Unduh versi PDF untuk dibaca secara luring atau dicetak sebagai materi kajian.</p>
                    </div>
                </div>
                <button class="bg-amber-400 text-emerald-950 px-8 py-3 rounded-md font-bold flex items-center gap-2 hover:bg-amber-300 transition-colors whitespace-nowrap">
                    <span class="material-symbols-outlined">download</span>
                    Download PDF
                </button>
            </section>
        </article>

        <!-- Sidebar -->
        <aside class="space-y-12 mt-12 lg:mt-0">
            <!-- Related Articles -->
            <section>
                <h3 class="font-headline text-lg font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-secondary rounded-full"></span>
                    Tulisan Terkait
                </h3>
                <div class="space-y-6">
                    <!-- Card 1 -->
                    <a class="group block bg-surface-container-lowest p-4 rounded-lg editorial-shadow transition-transform hover:-translate-y-1" href="#">
                        <div class="aspect-video rounded overflow-hidden mb-4">
                            <img alt="Detail of an open Quran on a wooden stand" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="close-up of an open holy Quran on a carved wooden stand in a dimly lit library with soft glowing lights" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCBc3cgDwPWAew9T_NPkBqBOEvPr5gqIe3ATQGHoWXQ9pgthsqEiMqbT9LeF8y3znXAbHEDvnv5AIMicF6jCDn3ZK6SIdM6YlyPODYH2WAxHjV7c7OOYooLBSOeRxNbHTa5_cyuK7hNHnwV2RwGJKaCaKgt-TB4WAR1prCKDo9gIHq5Elyv_OVaNEvXy6dqkBWAxxuCyVtGWQpRNTrt4AsHJsprhfFciXiQSzJ_qS0iCRmzus4L9abH4KjPuSESDZvk2LuihKmIXfVz"/>
                        </div>
                        <h4 class="font-headline text-sm font-bold text-primary leading-snug group-hover:text-secondary transition-colors">
                            Adab Membaca Al-Qur'an Menurut Imam Al-Ghazali
                        </h4>
                        <p class="text-[10px] uppercase font-bold text-on-surface-variant mt-2 tracking-widest">Akhlak • 5 Menit Baca</p>
                    </a>
                    <!-- Card 2 -->
                    <a class="group block bg-surface-container-lowest p-4 rounded-lg editorial-shadow transition-transform hover:-translate-y-1" href="#">
                        <div class="aspect-video rounded overflow-hidden mb-4">
                            <img alt="Muslim man praying in a serene environment" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="silhouetted figure of a person in prayer inside a grand mosque during twilight with deep blue and gold tones" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB1MAr3JG1W91wPazJVjYIdIBYhPIZok2aDhQuWlm6-giTrNao5YEbbKysoy2PolpGEhvYECbA4gS9ybVMrfT60xuRQpSb7fJ_zmUtpA5Ug7Y0ujpym8wkic1vR12Va8cNbeIR1y0lhixvgyYxl_YTQqjmLoQcLElIIgSkJYm-_svq7TQYGG3b6RuPUdlZqMPaHC9erL1zCVsyhxs8oIVKmIbg2nO0PJFdFoalEVzBPpRcIkRnzByq_InnHpbas2dUTMsV4wHCLSbv0"/>
                        </div>
                        <h4 class="font-headline text-sm font-bold text-primary leading-snug group-hover:text-secondary transition-colors">
                            Menjaga Kekhusyukan di Tengah Kesibukan Dunia
                        </h4>
                        <p class="text-[10px] uppercase font-bold text-on-surface-variant mt-2 tracking-widest">Tazkiyatun Nafs • 8 Menit Baca</p>
                    </a>
                </div>
            </section>

            <!-- Categories -->
            <section class="bg-surface-container-low p-8 rounded-xl border border-outline-variant/10">
                <h3 class="font-headline text-lg font-bold text-primary mb-6">Kategori</h3>
                <div class="flex flex-wrap gap-2">
                    <a class="bg-white px-4 py-2 rounded-md text-sm font-medium text-primary hover:bg-secondary hover:text-white transition-all shadow-sm" href="#">Fiqih</a>
                    <a class="bg-white px-4 py-2 rounded-md text-sm font-medium text-primary hover:bg-secondary hover:text-white transition-all shadow-sm" href="#">Tafsir</a>
                    <a class="bg-white px-4 py-2 rounded-md text-sm font-medium text-primary hover:bg-secondary hover:text-white transition-all shadow-sm" href="#">Sirah</a>
                    <a class="bg-white px-4 py-2 rounded-md text-sm font-medium text-primary hover:bg-secondary hover:text-white transition-all shadow-sm" href="#">Hadits</a>
                    <a class="bg-white px-4 py-2 rounded-md text-sm font-medium text-primary hover:bg-secondary hover:text-white transition-all shadow-sm" href="#">Akhlak</a>
                    <a class="bg-white px-4 py-2 rounded-md text-sm font-medium text-primary hover:bg-secondary hover:text-white transition-all shadow-sm" href="#">Aqidah</a>
                </div>
            </section>

            <!-- Newsletter / Call to Action -->
            <section class="bg-primary p-8 rounded-xl relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="font-headline text-xl font-bold text-white mb-3">Update Mingguan</h3>
                    <p class="text-emerald-200/80 text-sm mb-6 leading-relaxed">Dapatkan ringkasan tulisan dan jadwal kajian langsung di email Anda.</p>
                    <div class="space-y-3">
                        <input class="w-full bg-emerald-900/50 border-emerald-800 text-white rounded-md px-4 py-3 focus:ring-secondary focus:border-secondary placeholder:text-emerald-700" placeholder="Alamat Email" type="email"/>
                        <button class="w-full bg-secondary text-white font-bold py-3 rounded-md hover:bg-secondary/90 transition-colors">Berlangganan</button>
                    </div>
                </div>
                <!-- Decorative pattern mockup -->
                <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
                    <span class="material-symbols-outlined text-[150px] text-white">menu_book</span>
                </div>
            </section>
        </aside>
    </div>
</main>
<?= $this->endSection() ?>
