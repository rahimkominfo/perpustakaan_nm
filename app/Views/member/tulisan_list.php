<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>
<!-- Header Section -->
<div class="flex justify-between items-end mb-12">
    <div>
        <h2 class="text-4xl font-extrabold font-heading text-primary-900 tracking-tight">Tulisan Saya</h2>
        <p class="text-on-surface-variant mt-2 max-w-md font-body">Kelola seluruh naskah dan kontribusi intelektual Anda dalam perpustakaan digital ini.</p>
    </div>
    <a href="<?= base_url('member/tulisan/create') ?>" class="flex items-center gap-2 px-6 py-3 bg-primary-900 text-white rounded-xl font-bold hover:bg-primary-700 transition-all shadow-xl shadow-primary-900/10">
        <span class="material-symbols-outlined">add</span>
        Tambah Tulisan Baru
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
<div class="mb-8 p-4 bg-emerald-50 text-emerald-800 rounded-xl border border-emerald-200 flex items-center gap-3">
    <span class="material-symbols-outlined">check_circle</span>
    <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>

<!-- Table Section -->
<div class="bg-white rounded-xl border border-outline-variant/10 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-outline-variant/10 flex justify-between items-center bg-primary-50/30">
        <h3 class="font-heading font-bold text-xl text-primary-900">Daftar Manuskrip</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-primary-50/50">
                    <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-on-surface-variant font-heading">Judul</th>
                    <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-on-surface-variant font-heading">Status</th>
                    <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-on-surface-variant font-heading">Tanggal</th>
                    <th class="px-8 py-5 text-xs font-bold uppercase tracking-widest text-on-surface-variant font-heading text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/10">
                <?php if (!empty($tulisan)): ?>
                    <?php foreach ($tulisan as $t): ?>
                    <tr class="group hover:bg-primary-50/30 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div>
                                    <p class="font-bold text-on-surface group-hover:text-primary-900 transition-colors"><?= esc($t['title']) ?></p>
                                    <p class="text-xs text-on-surface-variant mt-1"><?= esc($t['category_name'] ?? 'Tanpa Kategori') ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <?php
                                $sClass = 'bg-gray-100 text-gray-800';
                                $sLabel = ucfirst($t['status']);
                                if ($t['status'] === 'published') { $sClass = 'bg-emerald-100 text-emerald-800'; $sLabel = 'Published'; }
                                elseif ($t['status'] === 'pending') { $sClass = 'bg-amber-100 text-amber-800'; $sLabel = 'Pending'; }
                                elseif ($t['status'] === 'draft') { $sClass = 'bg-gray-100 text-gray-600'; $sLabel = 'Draft'; }
                                elseif ($t['status'] === 'rejected') { $sClass = 'bg-red-100 text-red-800'; $sLabel = 'Ditolak'; }
                            ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[0.65rem] font-extrabold uppercase <?= $sClass ?>">
                                <?= $sLabel ?>
                            </span>
                        </td>
                        <td class="px-8 py-6 text-sm text-on-surface-variant"><?= date('d M Y', strtotime($t['created_at'])) ?></td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <?php if ($t['status'] === 'published'): ?>
                                <a href="<?= base_url('tulisan/detail/' . $t['slug']) ?>" class="w-10 h-10 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-primary-900 hover:text-white transition-all" title="Lihat">
                                    <span class="material-symbols-outlined text-[1.2rem]">visibility</span>
                                </a>
                                <?php endif; ?>
                                <a href="<?= base_url('member/tulisan/edit/' . $t['id']) ?>" class="w-10 h-10 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-primary-900 hover:text-white transition-all" title="Edit">
                                    <span class="material-symbols-outlined text-[1.2rem]">edit</span>
                                </a>
                                <form method="post" action="<?= base_url('member/tulisan/delete/' . $t['id']) ?>" onsubmit="return confirm('Yakin ingin menghapus tulisan ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="w-10 h-10 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-red-500 hover:text-white transition-all" title="Hapus">
                                        <span class="material-symbols-outlined text-[1.2rem]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-8 py-16 text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-5xl text-primary-500/20 mb-4 block">edit_note</span>
                            Belum ada tulisan. <a href="<?= base_url('member/tulisan/create') ?>" class="text-gold-500 font-bold">Mulai menulis!</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($tulisan)): ?>
    <div class="p-8 border-t border-outline-variant/10 flex justify-between items-center bg-primary-50/20">
        <p class="text-sm text-on-surface-variant">Menampilkan <span class="font-bold text-on-surface"><?= count($tulisan) ?></span> tulisan</p>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
