<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>
<!-- Header Section -->
<header class="mb-12">
    <h1 class="text-4xl font-extrabold text-primary-900 tracking-tight mb-2 font-heading">Selamat Datang, <?= esc(session()->get('user_name') ?? 'Member') ?></h1>
    <p class="text-on-surface-variant font-body">Kelola publikasi dan pantau perkembangan literasi digital Anda hari ini.</p>
</header>

<!-- Stats Grid -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
    <div class="bg-white p-8 rounded-xl border-l-4 border-primary-700 shadow-sm hover:translate-y-[-4px] transition-transform duration-300">
        <div class="flex justify-between items-start mb-4">
            <span class="material-symbols-outlined text-primary-900 text-3xl">description</span>
            <span class="text-xs font-bold font-heading text-primary-900 bg-primary-100 px-2 py-1 rounded">TOTAL</span>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-5xl font-extrabold text-primary-900"><?= $stats['total'] ?? 0 ?></span>
            <span class="text-on-surface-variant text-sm font-medium">Tulisan</span>
        </div>
        <p class="mt-4 text-xs text-on-surface-variant leading-relaxed">Seluruh naskah yang pernah Anda buat di platform ini.</p>
    </div>
    <div class="bg-white p-8 rounded-xl border-l-4 border-gold-500 shadow-sm hover:translate-y-[-4px] transition-transform duration-300">
        <div class="flex justify-between items-start mb-4">
            <span class="material-symbols-outlined text-gold-500 text-3xl">pending_actions</span>
            <span class="text-xs font-bold font-heading text-gold-500 bg-gold-100 px-2 py-1 rounded">PENDING</span>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-5xl font-extrabold text-gold-500"><?= $stats['pending'] ?? 0 ?></span>
            <span class="text-on-surface-variant text-sm font-medium">Draft</span>
        </div>
        <p class="mt-4 text-xs text-on-surface-variant leading-relaxed">Menunggu peninjauan oleh tim redaksi perpustakaan.</p>
    </div>
    <div class="bg-white p-8 rounded-xl border-l-4 border-emerald-500 shadow-sm hover:translate-y-[-4px] transition-transform duration-300">
        <div class="flex justify-between items-start mb-4">
            <span class="material-symbols-outlined text-emerald-600 text-3xl">verified</span>
            <span class="text-xs font-bold font-heading text-emerald-600 bg-emerald-50 px-2 py-1 rounded">PUBLISH</span>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-5xl font-extrabold text-emerald-700"><?= $stats['published'] ?? 0 ?></span>
            <span class="text-on-surface-variant text-sm font-medium">Aktif</span>
        </div>
        <p class="mt-4 text-xs text-on-surface-variant leading-relaxed">Sudah dapat dibaca oleh seluruh pengunjung perpustakaan.</p>
    </div>
</section>

<!-- Recent Posts Table -->
<section>
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-primary-900 font-heading">Tulisan Terakhir</h2>
        <a href="<?= base_url('member/tulisan') ?>" class="flex items-center gap-2 text-sm font-bold text-gold-500 hover:text-gold-100 transition-colors">
            Lihat Semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
    </div>
    <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-outline-variant/10">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-primary-50">
                    <th class="px-8 py-5 text-xs font-bold font-heading text-on-surface-variant uppercase tracking-widest">Judul Tulisan</th>
                    <th class="px-8 py-5 text-xs font-bold font-heading text-on-surface-variant uppercase tracking-widest text-center">Status</th>
                    <th class="px-8 py-5 text-xs font-bold font-heading text-on-surface-variant uppercase tracking-widest">Tanggal Pembuatan</th>
                    <th class="px-8 py-5 text-xs font-bold font-heading text-on-surface-variant uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/10">
                <?php if (!empty($recent_tulisan)): ?>
                    <?php foreach ($recent_tulisan as $t): ?>
                    <tr class="hover:bg-primary-50/30 transition-colors">
                        <td class="px-8 py-6">
                            <span class="text-on-surface font-semibold text-sm"><?= esc($t['title']) ?></span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-center">
                                <?php
                                    $sClass = 'bg-gray-100 text-gray-800';
                                    $sLabel = ucfirst($t['status']);
                                    $dotClass = 'bg-gray-500';
                                    if ($t['status'] === 'published') { $sClass = 'bg-emerald-100 text-emerald-800'; $dotClass = 'bg-emerald-600'; $sLabel = 'PUBLIK'; }
                                    elseif ($t['status'] === 'pending') { $sClass = 'bg-amber-100 text-amber-800'; $dotClass = 'bg-amber-500'; $sLabel = 'PENDING'; }
                                    elseif ($t['status'] === 'draft') { $sClass = 'bg-gray-100 text-gray-600'; $dotClass = 'bg-gray-400'; $sLabel = 'DRAFT'; }
                                    elseif ($t['status'] === 'rejected') { $sClass = 'bg-red-100 text-red-800'; $dotClass = 'bg-red-500'; $sLabel = 'DITOLAK'; }
                                ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full <?= $sClass ?> text-[10px] font-bold uppercase">
                                    <span class="w-1.5 h-1.5 rounded-full <?= $dotClass ?>"></span>
                                    <?= $sLabel ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-on-surface-variant text-xs"><?= date('d M Y', strtotime($t['created_at'])) ?></span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3">
                                <?php if ($t['status'] === 'published'): ?>
                                <a href="<?= base_url('tulisan/detail/' . $t['slug']) ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-primary-100 transition-colors">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </a>
                                <?php endif; ?>
                                <a href="<?= base_url('member/tulisan/edit/' . $t['id']) ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-primary-100 transition-colors">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-8 py-12 text-center text-on-surface-variant">Belum ada tulisan. <a href="<?= base_url('member/tulisan/create') ?>" class="text-gold-500 font-bold">Mulai menulis sekarang!</a></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Action Banner -->
<section class="mt-16 bg-primary-900 rounded-2xl p-10 flex flex-col md:flex-row items-center gap-10 overflow-hidden relative">
    <div class="absolute inset-0 pattern-overlay opacity-10"></div>
    <div class="relative z-10 flex-1">
        <h3 class="text-white text-3xl font-extrabold mb-4 tracking-tight font-heading">Siap Berbagi Ilmu Hari Ini?</h3>
        <p class="text-primary-100/70 font-body mb-8 max-w-lg">Kontribusi Anda sangat berharga bagi perpustakaan kami. Buat tulisan baru dan biarkan cahaya ilmu tersebar luas.</p>
        <a href="<?= base_url('member/tulisan/create') ?>" class="inline-block bg-gold-500 text-white font-bold px-8 py-4 rounded-md shadow-lg shadow-black/20 hover:scale-95 transition-transform duration-200">
            Mulai Menulis Sekarang
        </a>
    </div>
</section>
<?= $this->endSection() ?>
