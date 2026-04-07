<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="pt-32 pb-20 px-6 max-w-7xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="mb-12 flex items-center gap-2 text-sm font-heading text-on-surface-variant">
        <a class="hover:text-primary-700 transition-colors" href="<?= base_url('/') ?>">Beranda</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <a class="hover:text-primary-700 transition-colors" href="<?= base_url('tulisan') ?>">Tulisan</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-primary-900 font-semibold truncate max-w-[200px] md:max-w-none"><?= esc($tulisan['title']) ?></span>
    </nav>

    <div class="lg:grid lg:grid-cols-[1fr_320px] gap-16 items-start">
        <!-- Main Content Column -->
        <article>
            <header class="mb-10">
                <h1 class="font-heading text-4xl md:text-5xl font-extrabold text-primary-900 leading-tight mb-8 tracking-tight">
                    <?= esc($tulisan['title']) ?>
                </h1>
                <div class="flex flex-wrap items-center gap-6 text-on-surface-variant border-y border-outline-variant/15 py-6">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-gold-500" style="font-variation-settings: 'FILL' 1;">person</span>
                        <span class="font-semibold text-on-surface"><?= esc($tulisan['author_name'] ?? 'Anonim') ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-gold-500">calendar_today</span>
                        <span><?= date('d M Y', strtotime($tulisan['published_at'] ?? $tulisan['created_at'])) ?></span>
                    </div>
                    <?php if (!empty($tulisan['category_name'])): ?>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-gold-500">category</span>
                        <span class="bg-gold-100 text-gold-500 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider"><?= esc($tulisan['category_name']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-gold-500">visibility</span>
                        <span class="text-xs"><?= number_format($tulisan['views_count'] ?? 0) ?> dibaca</span>
                    </div>
                </div>
            </header>

            <?php if (!empty($tulisan['thumbnail'])): ?>
            <div class="mb-12 rounded-xl overflow-hidden shadow-xl bg-primary-50">
                <img alt="<?= esc($tulisan['title']) ?>" class="w-full h-[500px] object-cover" src="<?= base_url($tulisan['thumbnail']) ?>"/>
            </div>
            <?php endif; ?>

            <?php if ($tulisan['content_type'] === 'artikel'): ?>
            <div class="prose prose-emerald prose-lg max-w-none font-body text-on-surface leading-relaxed">
                <?= $tulisan['content'] ?>
            </div>
            <?php endif; ?>

            <?php if ($tulisan['content_type'] === 'pdf' && !empty($tulisan['pdf_file'])): ?>
            <!-- PDF Section -->
            <section class="mt-10 p-8 rounded-xl bg-primary-900 text-white flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 bg-primary-700 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-4xl text-gold-500">picture_as_pdf</span>
                    </div>
                    <div>
                        <h3 class="font-heading text-xl font-bold mb-1">Preview Salinan Digital</h3>
                        <p class="text-primary-100/70 text-sm">Unduh versi PDF untuk dibaca secara luring atau dicetak sebagai materi kajian.</p>
                    </div>
                </div>
                <a href="<?= base_url($tulisan['pdf_file']) ?>" target="_blank" class="bg-gold-500 text-primary-900 px-8 py-3 rounded-md font-bold flex items-center gap-2 hover:bg-gold-100 transition-colors whitespace-nowrap">
                    <span class="material-symbols-outlined">download</span>
                    Download PDF
                </a>
            </section>
            <?php endif; ?>
        </article>

        <!-- Sidebar -->
        <aside class="space-y-12 mt-12 lg:mt-0">
            <!-- Related Articles -->
            <?php if (!empty($related)): ?>
            <section>
                <h3 class="font-heading text-lg font-bold text-primary-900 mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-gold-500 rounded-full"></span>
                    Tulisan Terkait
                </h3>
                <div class="space-y-6">
                    <?php foreach ($related as $rel): ?>
                    <a class="group block bg-white p-4 rounded-lg shadow-sm border border-outline-variant/10 transition-transform hover:-translate-y-1" href="<?= base_url('tulisan/detail/' . $rel['slug']) ?>">
                        <?php if (!empty($rel['thumbnail'])): ?>
                        <div class="aspect-video rounded overflow-hidden mb-4">
                            <img alt="<?= esc($rel['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= base_url($rel['thumbnail']) ?>"/>
                        </div>
                        <?php endif; ?>
                        <h4 class="font-heading text-sm font-bold text-primary-900 leading-snug group-hover:text-gold-500 transition-colors">
                            <?= esc($rel['title']) ?>
                        </h4>
                        <p class="text-[10px] uppercase font-bold text-on-surface-variant mt-2 tracking-widest"><?= esc($rel['author_name'] ?? '') ?></p>
                    </a>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </aside>
    </div>
</main>
<?= $this->endSection() ?>
