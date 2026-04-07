<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="max-w-7xl mx-auto px-6 md:px-12 pt-32 pb-24">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 mb-8 text-sm text-on-surface-variant font-heading">
        <a class="hover:text-primary-700 transition-colors" href="<?= base_url('/') ?>">Beranda</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-gold-500">Galeri Gambar</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
        <div class="max-w-2xl">
            <h1 class="text-5xl md:text-6xl font-extrabold text-primary-900 tracking-tight mb-4 font-heading">Galeri Gambar</h1>
            <p class="text-on-surface-variant text-lg leading-relaxed font-body">Koleksi visual warisan Islam, dokumentasi kegiatan, dan materi edukatif dalam format resolusi tinggi.</p>
        </div>
        <div class="flex gap-2 font-heading">
            <a href="<?= base_url('arsip/gambar') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= empty($filter) ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Semua</a>
            <a href="<?= base_url('arsip/gambar?category=kegiatan') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= ($filter ?? '') === 'kegiatan' ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Kegiatan</a>
            <a href="<?= base_url('arsip/gambar?category=infografis') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= ($filter ?? '') === 'infografis' ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Infografis</a>
            <a href="<?= base_url('arsip/gambar?category=poster') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= ($filter ?? '') === 'poster' ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Poster</a>
        </div>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (!empty($images)): ?>
            <?php foreach ($images as $i => $img): ?>
            <a href="<?= base_url($img['file_path']) ?>" class="glightbox group relative overflow-hidden rounded-xl <?= $i === 0 ? 'lg:col-span-2' : '' ?> cursor-zoom-in" data-gallery="main-gallery" data-title="<?= esc($img['title']) ?>" data-description="<?= esc($img['description'] ?? '') ?>">
                <div class="<?= $i === 0 ? 'aspect-[16/9]' : 'aspect-square' ?> bg-primary-50 overflow-hidden">
                    <img alt="<?= esc($img['title']) ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?= base_url($img['file_path']) ?>"/>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-primary-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                    <span class="text-gold-100 text-xs font-bold uppercase tracking-widest mb-2 font-heading"><?= esc(ucfirst($img['category'] ?? '')) ?></span>
                    <h3 class="text-white text-2xl font-bold mb-2 font-heading"><?= esc($img['title']) ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-3 text-center py-20 text-on-surface-variant font-body">
                <span class="material-symbols-outlined text-6xl text-primary-500/20 mb-4 block">image</span>
                <p class="text-lg">Belum ada gambar yang diupload.</p>
            </div>
        <?php endif; ?>
    </div>
</main>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script>
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true
    });
</script>
<?= $this->endSection() ?>
