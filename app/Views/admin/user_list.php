<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="flex justify-between items-end mb-12">
    <div>
        <h2 class="font-heading text-4xl font-extrabold text-primary-900 tracking-tight mb-2">Manajemen Pengguna</h2>
        <p class="text-on-surface-variant font-body text-base max-w-2xl">Kelola data anggota, moderator, dan administrator perpustakaan digital Jami Nailul Maram.</p>
    </div>
    <a href="<?= base_url('admin/users/create') ?>" class="flex items-center gap-2 bg-gradient-to-br from-primary-900 to-primary-700 text-white px-6 py-3 rounded-lg font-bold shadow-xl hover:shadow-primary-900/20 transition-all hover:-translate-y-0.5 active:scale-95 font-heading">
        <span class="material-symbols-outlined">person_add</span>
        Tambah User Baru
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl mb-6 border border-emerald-100 font-semibold text-center">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-100 font-semibold text-center">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<!-- Stats Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
    <div class="bg-white p-6 rounded-xl border border-outline-variant/15 shadow-sm hover:border-primary-700/30 transition-colors group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-1 font-heading">Total Users</p>
                <h3 class="text-3xl font-extrabold text-primary-900 font-heading"><?= count($users ?? []) ?></h3>
            </div>
            <div class="bg-primary-50 p-2 rounded-lg text-primary-900 group-hover:bg-primary-900 group-hover:text-white transition-colors">
                <span class="material-symbols-outlined">group</span>
            </div>
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="bg-white rounded-xl shadow-sm border border-outline-variant/10 overflow-hidden">
    <!-- Main Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-primary-50/50 text-on-surface-variant font-bold text-[11px] uppercase tracking-[0.15em] font-heading">
                    <th class="px-8 py-4">Pengguna</th>
                    <th class="px-8 py-4">Peran</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4">Tgl. Bergabung</th>
                    <th class="px-8 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/10">
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-primary-50/10 transition-colors group">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <?php if ($user['avatar']): ?>
                                    <img alt="<?= esc($user['full_name']) ?>" class="w-10 h-10 rounded-full border-2 border-white shadow-sm" src="<?= base_url($user['avatar']) ?>"/>
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-900 font-bold uppercase text-xs">
                                        <?= substr($user['full_name'], 0, 2) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="font-body">
                                    <p class="text-sm font-bold text-primary-900"><?= esc($user['full_name']) ?></p>
                                    <p class="text-xs text-on-surface-variant"><?= esc($user['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <?php
                                $roleClass = $user['role'] === 'admin' ? 'bg-primary-100 text-primary-900' : 'bg-gold-50 text-gold-600';
                            ?>
                            <span class="px-3 py-1 <?= $roleClass ?> text-[10px] font-bold rounded-full uppercase tracking-wider font-heading"><?= esc(ucfirst($user['role'])) ?></span>
                        </td>
                        <td class="px-8 py-5">
                            <?php if ($user['is_active']): ?>
                                <div class="flex items-center gap-1.5 text-emerald-600 font-bold text-xs font-heading">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </div>
                            <?php else: ?>
                                <div class="flex items-center gap-1.5 text-red-600 font-bold text-xs font-heading">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Nonaktif
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-8 py-5 text-sm text-on-surface-variant font-body"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="<?= base_url('admin/users/toggle/' . $user['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center <?= $user['is_active'] ? 'text-red-500 hover:bg-red-50' : 'text-emerald-500 hover:bg-emerald-50' ?> transition-all" title="<?= $user['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                        <span class="material-symbols-outlined text-lg"><?= $user['is_active'] ? 'block' : 'check_circle' ?></span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center text-on-surface-variant italic">Belum ada data pengguna.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
