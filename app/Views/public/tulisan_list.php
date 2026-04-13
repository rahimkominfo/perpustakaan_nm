<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="pt-32 pb-20 px-6 max-w-5xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="mb-8 flex items-center gap-2 text-sm text-on-surface-variant font-medium font-heading">
        <a class="hover:text-primary-700 transition-colors" href="<?= base_url('/') ?>">Beranda</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-gold-500">Tulisan</span>
    </nav>

    <!-- Page Header -->
    <header class="mb-12">
        <h1 class="text-5xl font-extrabold tracking-tight text-primary-900 mb-4 font-heading">Tulisan & Artikel</h1>
        <div class="w-24 h-1.5 bg-gold-500 rounded-full"></div>
    </header>

    <!-- Search and Filter Section -->
    <section class="mb-16 space-y-6">
        <form method="get" action="<?= base_url('tulisan') ?>">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-8 relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/60">search</span>
                <input name="search" value="<?= esc($filters['search'] ?? '') ?>" class="w-full pl-12 pr-4 py-4 bg-primary-50 border-none focus:ring-1 focus:ring-gold-500 rounded-xl text-on-surface placeholder:text-on-surface-variant/60" placeholder="Cari judul tulisan atau penulis..." type="text"/>
            </div>
            <div class="md:col-span-4">
                <div class="relative h-full">
                    <select name="category" onchange="this.form.submit()" class="w-full h-full px-4 py-4 bg-primary-50 border-none focus:ring-1 focus:ring-gold-500 rounded-xl appearance-none text-on-surface-variant font-medium">
                        <option value="">Semua Kategori</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($filters['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/60">expand_more</span>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-3 items-center">
            <a href="<?= base_url('tulisan') ?>" class="px-6 py-2 rounded-full <?= empty($filters['type']) ? 'bg-primary-900 text-white shadow-lg shadow-primary-900/10' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> font-semibold text-sm transition-all">Semua</a>
            <a href="<?= base_url('tulisan?type=artikel') ?>" class="px-6 py-2 rounded-full <?= ($filters['type'] ?? '') === 'artikel' ? 'bg-primary-900 text-white shadow-lg shadow-primary-900/10' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> font-semibold text-sm transition-all">Artikel</a>
            <a href="<?= base_url('tulisan?type=pdf') ?>" class="px-6 py-2 rounded-full <?= ($filters['type'] ?? '') === 'pdf' ? 'bg-primary-900 text-white shadow-lg shadow-primary-900/10' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> font-semibold text-sm transition-all">PDF/Modul</a>
        </div>
        </form>
    </section>

    <!-- Main Content: Article Cards -->
    <div class="space-y-8">
        <?php if (!empty($tulisan)): ?>
            <?php foreach ($tulisan as $t): ?>
            <article class="flex flex-col md:flex-row gap-8 p-6 bg-white rounded-xl hover:bg-primary-50/30 transition-all group border border-outline-variant/10 shadow-sm">
                <div class="w-full md:w-72 shrink-0 aspect-[4/3] rounded-lg overflow-hidden relative shadow-sm">
                    <?php if (!empty($t['thumbnail'])): ?>
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= base_url($t['thumbnail']) ?>" alt="<?= esc($t['title']) ?>"/>
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-primary-100 to-primary-50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-5xl text-primary-500/30">article</span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($t['category_name'])): ?>
                        <div class="absolute top-4 left-4">
                            <span class="bg-gold-100 text-gold-500 px-3 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider"><?= esc($t['category_name']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex flex-col justify-between py-1">
                    <div>
                        <div class="flex items-center gap-3 text-xs text-on-surface-variant mb-3">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">person</span> <?= esc($t['author_name'] ?? 'Anonim') ?></span>
                            <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">calendar_today</span> <?= date('d M Y', strtotime($t['published_at'] ?? $t['created_at'])) ?></span>
                        </div>
                        <h2 class="text-2xl font-bold text-primary-900 mb-3 group-hover:text-gold-500 transition-colors font-heading"><?= esc($t['title']) ?></h2>
                        <p class="text-on-surface-variant line-clamp-3 leading-relaxed mb-6"><?= esc($t['excerpt'] ?? '') ?></p>
                    </div>
                    <a class="inline-flex items-center gap-2 text-gold-500 font-bold hover:gap-4 transition-all w-fit" href="<?= base_url('tulisan/detail/' . $t['slug']) ?>">
                        Baca Selengkapnya
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-20 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl text-primary-500/20 mb-4 block">search_off</span>
                <p class="text-lg">Belum ada tulisan yang ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (($totalPages ?? 1) > 1): ?>
    <nav class="mt-20 flex justify-center items-center gap-2">
        <?php if ($currentPage > 1): ?>
            <a href="<?= base_url('tulisan?page=' . ($currentPage - 1)) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant/30 text-on-surface-variant hover:bg-primary-50 transition-colors">
                <span class="material-symbols-outlined">chevron_left</span>
            </a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="<?= base_url('tulisan?page=' . $i) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg <?= $i == $currentPage ? 'bg-primary-900 text-white font-bold shadow-md shadow-primary-900/20' : 'hover:bg-primary-50 text-on-surface transition-colors' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= base_url('tulisan?page=' . ($currentPage + 1)) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant/30 text-on-surface-variant hover:bg-primary-50 transition-colors">
                <span class="material-symbols-outlined">chevron_right</span>
            </a>
        <?php endif; ?>
    </nav>
    <?php endif; ?>
</main>
<?= $this->endSection() ?>
