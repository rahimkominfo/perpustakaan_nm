<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="pt-32 pb-20 px-6 md:px-12 max-w-7xl mx-auto min-h-screen">
    <!-- Breadcrumb & Title Section -->
    <div class="mb-12 relative">
        <nav aria-label="Breadcrumb" class="flex mb-4 text-xs font-heading text-on-surface-variant uppercase tracking-widest">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="hover:text-primary-700 transition-colors" href="<?= base_url('/') ?>">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-[10px] mx-1">chevron_right</span>
                        <span class="text-primary-900 font-semibold">Katalog Buku</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl md:text-6xl font-extrabold text-primary-900 tracking-tight mb-4 leading-tight font-heading">Katalog Perpustakaan Fisik</h1>
        <p class="text-on-surface-variant max-w-2xl font-body leading-relaxed opacity-80">
            Telusuri koleksi fisik perpustakaan Masjid Jami Nailul Maram. Dari literatur klasik Islam hingga karya kontemporer, tersedia untuk dipelajari di tempat maupun dipinjam.
        </p>
    </div>

    <!-- Filters Section -->
    <section class="mb-12 flex flex-col lg:flex-row gap-6 items-end lg:items-center justify-between">
        <div class="w-full lg:w-1/2 flex flex-col gap-2">
            <label class="text-[10px] uppercase tracking-widest font-bold text-gold-500 font-heading">Pencarian Koleksi</label>
            <form method="get" action="<?= base_url('katalog-buku') ?>">
                <div class="relative group">
                    <input name="search" value="<?= esc($filters['search'] ?? '') ?>" class="w-full bg-primary-50 border-b-2 border-outline-variant focus:border-gold-500 transition-all outline-none py-4 px-12 font-body text-lg rounded-t-lg" placeholder="Judul, Penulis, atau ISBN..." type="text"/>
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary-900/40">search</span>
                </div>
            </form>
        </div>
        <div class="flex gap-4 w-full lg:w-auto">
            <div class="flex-1 lg:flex-initial">
                <label class="block text-[10px] uppercase tracking-widest font-bold text-gold-500 font-heading mb-2">Status Ketersediaan</label>
                <div class="flex bg-primary-50 p-1 rounded-xl">
                    <a href="<?= base_url('katalog-buku') ?>" class="px-6 py-2 rounded-lg text-sm font-semibold <?= empty($filters['status']) ? 'bg-white text-primary-900 shadow-sm' : 'text-on-surface-variant hover:text-primary-900' ?> transition-all">Semua</a>
                    <a href="<?= base_url('katalog-buku?status=tersedia') ?>" class="px-6 py-2 rounded-lg text-sm font-medium <?= ($filters['status'] ?? '') === 'tersedia' ? 'bg-white text-primary-900 shadow-sm' : 'text-on-surface-variant hover:text-primary-900' ?> transition-colors">Tersedia</a>
                    <a href="<?= base_url('katalog-buku?status=dipinjam') ?>" class="px-6 py-2 rounded-lg text-sm font-medium <?= ($filters['status'] ?? '') === 'dipinjam' ? 'bg-white text-primary-900 shadow-sm' : 'text-on-surface-variant hover:text-primary-900' ?> transition-colors">Dipinjam</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Book Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">
        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>
            <div class="group flex flex-col bg-white rounded-xl overflow-hidden transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl border border-outline-variant/10 shadow-sm">
                <div class="relative aspect-[3/4] overflow-hidden bg-primary-50">
                    <?php if (!empty($book['cover_image'])): ?>
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?= base_url($book['cover_image']) ?>" alt="<?= esc($book['title']) ?>"/>
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-primary-100 to-primary-50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-7xl text-primary-500/20">menu_book</span>
                        </div>
                    <?php endif; ?>
                    <div class="absolute top-4 right-4">
                        <?php
                            $statusColor = 'bg-emerald-100 text-emerald-800';
                            $dotColor = 'bg-emerald-500';
                            $statusLabel = 'Tersedia';
                            if ($book['status'] === 'dipinjam') { $statusColor = 'bg-red-100 text-red-800'; $dotColor = 'bg-red-500'; $statusLabel = 'Dipinjam'; }
                            elseif ($book['status'] === 'hilang_rusak') { $statusColor = 'bg-amber-100 text-amber-800'; $dotColor = 'bg-amber-500'; $statusLabel = 'Rusak'; }
                        ?>
                        <span class="flex items-center gap-1.5 px-3 py-1 rounded-full <?= $statusColor ?> text-[10px] font-bold uppercase tracking-wider shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full <?= $dotColor ?>"></span> <?= $statusLabel ?>
                        </span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <?php if (!empty($book['category_name'])): ?>
                        <span class="text-[10px] text-gold-500 font-bold uppercase tracking-tighter mb-1"><?= esc($book['category_name']) ?></span>
                    <?php endif; ?>
                    <h3 class="text-lg font-bold text-primary-900 leading-tight mb-2 line-clamp-2 font-heading"><?= esc($book['title']) ?></h3>
                    <p class="text-sm text-on-surface-variant font-medium mt-auto italic"><?= esc($book['author']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-4 text-center py-20 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl text-primary-500/20 mb-4 block">search_off</span>
                <p class="text-lg">Tidak ada buku yang ditemukan.</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Pagination Section -->
    <?php if (($totalPages ?? 1) > 1): ?>
    <section class="mt-20 flex flex-col items-center gap-6">
        <div class="flex items-center gap-2">
            <?php if ($currentPage > 1): ?>
                <a href="<?= base_url('katalog-buku?page=' . ($currentPage - 1)) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary-700 hover:text-primary-700 transition-all">
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="<?= base_url('katalog-buku?page=' . $i) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg <?= $i == $currentPage ? 'bg-primary-900 text-white font-bold shadow-lg shadow-primary-900/20' : 'border border-outline-variant text-on-surface-variant hover:border-primary-700 hover:text-primary-700' ?> transition-all"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($currentPage < $totalPages): ?>
                <a href="<?= base_url('katalog-buku?page=' . ($currentPage + 1)) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary-700 hover:text-primary-700 transition-all">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </a>
            <?php endif; ?>
        </div>
        <p class="text-[10px] font-heading text-on-surface-variant uppercase tracking-widest">Menampilkan <?= count($books ?? []) ?> dari <?= ($totalPages ?? 1) * 12 ?> Koleksi</p>
    </section>
    <?php endif; ?>
</main>
<?= $this->endSection() ?>
