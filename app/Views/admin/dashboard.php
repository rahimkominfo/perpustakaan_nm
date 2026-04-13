<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Welcome Header -->
<section class="flex justify-between items-end">
    <div>
        <h2 class="text-5xl font-extrabold text-primary-900 -tracking-[0.02em] font-heading">Admin Overview</h2>
        <p class="text-on-surface-variant max-w-xl leading-relaxed mt-2 font-body">
            Selamat datang, <?= esc(session()->get('user_name') ?? 'Admin') ?>. Berikut ringkasan performa dan aktivitas Arsip Digital Masjid Jami Nailul Maram.
        </p>
    </div>
</section>

<?php if (session()->getFlashdata('success')): ?>
<div class="mt-6 p-4 bg-emerald-50 text-emerald-800 rounded-xl border border-emerald-200 flex items-center gap-3">
    <span class="material-symbols-outlined">check_circle</span>
    <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>

<!-- Stats Bento Grid -->
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
    <div class="bg-white p-6 rounded-xl border border-outline-variant/10 shadow-sm group hover:border-gold-500/30 transition-all duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-primary-100 rounded-lg text-primary-900">
                <span class="material-symbols-outlined">edit_note</span>
            </div>
        </div>
        <h3 class="text-on-surface-variant text-sm font-semibold mb-1 uppercase tracking-wider font-heading">Total Tulisan</h3>
        <p class="text-4xl font-extrabold text-primary-900 font-heading"><?= $stats['tulisan'] ?? 0 ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-outline-variant/10 shadow-sm group hover:border-gold-500/30 transition-all duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-gold-100 rounded-lg text-gold-500">
                <span class="material-symbols-outlined">book</span>
            </div>
        </div>
        <h3 class="text-on-surface-variant text-sm font-semibold mb-1 uppercase tracking-wider font-heading">Total Buku</h3>
        <p class="text-4xl font-extrabold text-primary-900 font-heading"><?= $stats['books'] ?? 0 ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-outline-variant/10 shadow-sm group hover:border-gold-500/30 transition-all duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600">
                <span class="material-symbols-outlined">perm_media</span>
            </div>
        </div>
        <h3 class="text-on-surface-variant text-sm font-semibold mb-1 uppercase tracking-wider font-heading">Total Media</h3>
        <p class="text-4xl font-extrabold text-primary-900 font-heading"><?= $stats['media'] ?? 0 ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-outline-variant/10 shadow-sm group hover:border-gold-500/30 transition-all duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                <span class="material-symbols-outlined">group</span>
            </div>
        </div>
        <h3 class="text-on-surface-variant text-sm font-semibold mb-1 uppercase tracking-wider font-heading">Pengguna Aktif</h3>
        <p class="text-4xl font-extrabold text-primary-900 font-heading"><?= $stats['users'] ?? 0 ?></p>
    </div>
</section>

<!-- Main Interactive Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start mt-8">
    <!-- Waiting for Moderation Table -->
    <section class="lg:col-span-2 bg-white rounded-2xl overflow-hidden shadow-sm border border-outline-variant/10">
        <div class="p-6 border-b border-primary-50 flex justify-between items-center bg-white">
            <div>
                <h3 class="text-xl font-bold text-primary-900 font-heading">Menunggu Moderasi</h3>
                <p class="text-xs text-on-surface-variant font-medium mt-1 font-body"><?= count($pending_tulisan ?? []) ?> tulisan menunggu persetujuan Anda</p>
            </div>
            <a class="text-gold-500 font-bold text-xs uppercase tracking-widest hover:underline decoration-2 underline-offset-4 transition-all font-heading" href="<?= base_url('admin/moderasi') ?>">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-primary-50/30">
                        <th class="px-6 py-4 text-[11px] uppercase tracking-widest text-on-surface-variant font-bold font-heading">Judul</th>
                        <th class="px-6 py-4 text-[11px] uppercase tracking-widest text-on-surface-variant font-bold font-heading">Penulis</th>
                        <th class="px-6 py-4 text-[11px] uppercase tracking-widest text-on-surface-variant font-bold font-heading">Tanggal</th>
                        <th class="px-6 py-4 text-[11px] uppercase tracking-widest text-on-surface-variant font-bold font-heading text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-50">
                    <?php if (!empty($pending_tulisan)): ?>
                        <?php foreach (array_slice($pending_tulisan, 0, 5) as $pt): ?>
                        <tr class="hover:bg-primary-50/10 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded bg-primary-50 flex items-center justify-center text-primary-900 font-heading">
                                        <span class="material-symbols-outlined">description</span>
                                    </div>
                                    <p class="text-sm font-bold text-on-surface group-hover:text-primary-900 transition-colors font-body"><?= esc($pt['title']) ?></p>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm text-on-surface-variant font-body"><?= esc($pt['author_name'] ?? 'Unknown') ?></td>
                            <td class="px-6 py-5 text-sm text-on-surface-variant font-body"><?= date('d M Y', strtotime($pt['created_at'])) ?></td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end space-x-2 items-center">
                                    <a href="<?= base_url('tulisan/detail/' . $pt['slug']) ?>" target="_blank" class="p-1.5 rounded-md hover:bg-blue-50 text-blue-600 transition-colors" title="Lihat Detail">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                    <form method="post" action="<?= base_url('admin/tulisan/approve/' . $pt['id']) ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="p-1.5 rounded-md hover:bg-emerald-50 text-emerald-600 transition-colors" title="Setujui">
                                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                        </button>
                                    </form>
                                    <form method="post" action="<?= base_url('admin/tulisan/reject/' . $pt['id']) ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="p-1.5 rounded-md hover:bg-red-50 text-red-600 transition-colors" title="Tolak">
                                            <span class="material-symbols-outlined text-[20px]">cancel</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-4xl text-primary-500/20 mb-2 block">task_alt</span>
                                Tidak ada tulisan yang menunggu moderasi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Aktivitas Terbaru -->
    <section class="bg-white rounded-2xl shadow-sm border border-outline-variant/10 overflow-hidden">
        <div class="p-6 border-b border-primary-50">
            <h3 class="text-xl font-bold text-primary-900 font-heading">Aktivitas Terbaru</h3>
        </div>
        <div class="p-6">
            <div class="relative space-y-8 before:absolute before:left-4 before:top-2 before:bottom-2 before:w-px before:bg-primary-100">
                <?php if (!empty($recent_activity)): ?>
                    <?php foreach ($recent_activity as $log): ?>
                    <div class="relative pl-10">
                        <span class="absolute left-0 top-0 w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center z-10 border-2 border-white ring-4 ring-emerald-50">
                            <span class="material-symbols-outlined text-sm">bolt</span>
                        </span>
                        <div>
                            <p class="text-sm text-on-surface font-semibold font-body"><?= esc($log['action']) ?></p>
                            <p class="text-xs text-on-surface-variant mt-1 font-body"><?= esc($log['user_name'] ?? '') ?> • <?= date('d M Y H:i', strtotime($log['created_at'])) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="pl-10 text-sm text-on-surface-variant">Belum ada aktivitas.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
