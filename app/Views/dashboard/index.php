<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
    <!-- Header Section -->
    <header class="mb-12">
        <h1 class="text-4xl font-extrabold text-primary tracking-tight mb-2">Selamat Datang, Ahmad</h1>
        <p class="text-on-surface-variant font-body">Kelola publikasi dan pantau perkembangan literasi digital Anda hari ini.</p>
    </header>

    <!-- Stats Grid -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <!-- Stat Card 1 -->
        <div class="bg-surface-container-lowest p-8 rounded-xl border-l-4 border-primary shadow-sm hover:translate-y-[-4px] transition-transform duration-300">
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-primary-container text-3xl" data-icon="description">description</span>
                <span class="text-xs font-bold font-label text-primary-container bg-primary-fixed px-2 py-1 rounded">TOTAL</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-5xl font-extrabold text-primary">5</span>
                <span class="text-on-surface-variant text-sm font-medium">Tulisan</span>
            </div>
            <p class="mt-4 text-xs text-on-surface-variant leading-relaxed">Seluruh naskah yang pernah Anda buat di platform ini.</p>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-surface-container-lowest p-8 rounded-xl border-l-4 border-secondary shadow-sm hover:translate-y-[-4px] transition-transform duration-300">
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-secondary text-3xl" data-icon="pending_actions">pending_actions</span>
                <span class="text-xs font-bold font-label text-secondary-container bg-secondary-fixed-dim px-2 py-1 rounded">PENDING</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-5xl font-extrabold text-secondary">2</span>
                <span class="text-on-surface-variant text-sm font-medium">Draft</span>
            </div>
            <p class="mt-4 text-xs text-on-surface-variant leading-relaxed">Menunggu peninjauan oleh tim redaksi perpustakaan.</p>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-surface-container-lowest p-8 rounded-xl border-l-4 border-tertiary-fixed-dim shadow-sm hover:translate-y-[-4px] transition-transform duration-300">
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-on-tertiary-container text-3xl" data-icon="verified">verified</span>
                <span class="text-xs font-bold font-label text-on-tertiary-container bg-tertiary-fixed px-2 py-1 rounded">PUBLISH</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-5xl font-extrabold text-tertiary">3</span>
                <span class="text-on-surface-variant text-sm font-medium">Aktif</span>
            </div>
            <p class="mt-4 text-xs text-on-surface-variant leading-relaxed">Sudah dapat dibaca oleh seluruh pengunjung perpustakaan.</p>
        </div>
    </section>

    <!-- Recent Posts Table -->
    <section>
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-primary">Tulisan Terakhir</h2>
            <button class="flex items-center gap-2 text-sm font-bold text-secondary hover:text-secondary-fixed-variant transition-colors">
                Lihat Semua <span class="material-symbols-outlined text-sm" data-icon="arrow_forward">arrow_forward</span>
            </button>
        </div>
        <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-outline-variant/10">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="px-8 py-5 text-xs font-bold font-label text-on-surface-variant uppercase tracking-widest">Judul Tulisan</th>
                        <th class="px-8 py-5 text-xs font-bold font-label text-on-surface-variant uppercase tracking-widest text-center">Status</th>
                        <th class="px-8 py-5 text-xs font-bold font-label text-on-surface-variant uppercase tracking-widest">Tanggal Pembuatan</th>
                        <th class="px-8 py-5 text-xs font-bold font-label text-on-surface-variant uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    <!-- Row 1 -->
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <td class="px-8 py-6">
                            <span class="text-on-surface font-semibold text-sm">Adab Menuntut Ilmu dalam Islam</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    PUBLIK
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-on-surface-variant text-xs">12 Okt 2024</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3">
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
                                </button>
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <td class="px-8 py-6">
                            <span class="text-on-surface font-semibold text-sm">Sejarah Masjid Nailul Maram</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    PENDING
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-on-surface-variant text-xs">10 Okt 2024</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3">
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
                                </button>
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <td class="px-8 py-6">
                            <span class="text-on-surface font-semibold text-sm">Kekuatan Doa di Sepertiga Malam</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    PUBLIK
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-on-surface-variant text-xs">05 Okt 2024</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3">
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-lg" data-icon="visibility">visibility</span>
                                </button>
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Action Banner (Bento Style) -->
    <section class="mt-16 bg-primary-container rounded-2xl p-10 flex flex-col md:flex-row items-center gap-10 overflow-hidden relative">
        <div class="absolute inset-0 pattern-overlay opacity-10"></div>
        <div class="relative z-10 flex-1">
            <h3 class="text-white text-3xl font-extrabold mb-4 tracking-tight">Siap Berbagi Ilmu Hari Ini?</h3>
            <p class="text-primary-fixed-dim font-body mb-8 max-w-lg">Kontribusi Anda sangat berharga bagi perpustakaan kami. Buat tulisan baru dan biarkan cahaya ilmu tersebar luas.</p>
            <button class="bg-secondary-container text-on-secondary-container font-bold px-8 py-4 rounded-md shadow-lg shadow-black/20 hover:scale-95 transition-transform duration-200">
                Mulai Menulis Sekarang
            </button>
        </div>
        <div class="relative z-10 w-full md:w-1/3">
            <div class="aspect-video rounded-xl bg-white/10 backdrop-blur-md p-2 border border-white/20">
                <img alt="Writing Inspiration" class="w-full h-full object-cover rounded-lg" data-alt="minimal workspace with open notebook, fountain pen, and a cup of coffee on a wooden desk with soft natural light" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2mqbTuvBz4w-G7YpuXfKIBr1FxS3XfBiPu9DJ0lfX8s8KB08K2t_UAyXjXeKYmYplmbXC4iJLnJW3UL5fKx9nhXPCyrS7vVzjZAXfkfsvhJ0qoe8pnf5CBxUk86bQnFjISbRJPPuHgKZ9ckvnCfFV3IOUawtRGHSTd6-9OabhXS4Ry2Bn26VV-v-Q7S14ZfwrGIIfFclmhjfAuZ-brpsbos3rnsIOsGX4Tf7REhwyOkF3iopeGIlOfa1gus8vyxHsRYCkDjFf0w73"/>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>
