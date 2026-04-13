<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Header & Primary Action -->
<div class="flex justify-between items-end mb-12">
    <div class="space-y-2">
        <div class="flex items-center space-x-2 text-gold-500 font-bold text-sm tracking-widest uppercase font-heading">
            <span class="h-px w-8 bg-gold-500"></span>
            <span>Inventory Management</span>
        </div>
        <h2 class="text-4xl font-extrabold text-primary-900 tracking-tight leading-none font-heading">Kelola Koleksi Pustaka</h2>
        <p class="text-on-surface-variant max-w-lg leading-relaxed font-body">Kelola data buku fisik dan digital dalam arsip Jami Nailul Maram secara efisien.</p>
    </div>
    <a href="<?= base_url('admin/buku/create') ?>" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-8 py-4 rounded-xl font-bold flex items-center space-x-3 shadow-xl shadow-primary-900/20 hover:scale-105 transition-transform font-heading">
        <span class="material-symbols-outlined">add_circle</span>
        <span>Tambah Buku Baru</span>
    </a>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-4 gap-6 mb-12">
    <div class="bg-white p-6 rounded-2xl border border-outline-variant/10 hover:border-gold-500/30 transition-colors group">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-primary-50 rounded-lg group-hover:bg-primary-100 transition-colors text-primary-900">
                <span class="material-symbols-outlined">auto_stories</span>
            </div>
        </div>
        <p class="text-on-surface-variant text-sm font-semibold font-heading">Total Judul</p>
        <h3 class="text-3xl font-extrabold text-primary-900 font-heading"><?= count($books ?? []) ?></h3>
    </div>
</div>

<!-- Data Table Section -->
<div class="bg-white rounded-3xl border border-outline-variant/10 shadow-sm overflow-hidden">
    <div class="px-8 py-6 border-b border-outline-variant/10 flex justify-between items-center bg-primary-50/30">
        <div class="flex items-center space-x-4 font-heading">
            <span class="text-sm text-on-surface-variant">Menampilkan <b><?= count($books ?? []) ?></b> buku</span>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs uppercase tracking-widest text-on-surface-variant/60 font-bold border-b border-outline-variant/5 font-heading">
                    <th class="px-8 py-5">Cover</th>
                    <th class="px-6 py-5">Judul & ISBN</th>
                    <th class="px-6 py-5">Penulis</th>
                    <th class="px-6 py-5">Kategori</th>
                    <th class="px-6 py-5">Status</th>
                    <th class="px-8 py-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/5">
                <?php if (!empty($books)): ?>
                    <?php foreach ($books as $book): ?>
                    <tr class="group hover:bg-primary-50/10 transition-colors">
                        <td class="px-8 py-4">
                            <?php if (!empty($book['cover_image'])): ?>
                                <img alt="<?= esc($book['title']) ?>" class="w-12 h-16 object-cover rounded shadow-md group-hover:scale-110 transition-transform" src="<?= base_url($book['cover_image']) ?>"/>
                            <?php else: ?>
                                <div class="w-12 h-16 bg-primary-50 rounded flex items-center justify-center text-primary-300">
                                    <span class="material-symbols-outlined">book</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 font-body">
                            <p class="font-bold text-primary-900 group-hover:text-gold-500 transition-colors"><?= esc($book['title']) ?></p>
                            <p class="text-xs text-on-surface-variant font-mono">ISBN: <?= esc($book['isbn'] ?: '-') ?></p>
                        </td>
                        <td class="px-6 py-4 font-body">
                            <p class="text-sm text-on-surface"><?= esc($book['author']) ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gold-100 text-gold-500 font-heading"><?= esc($book['category_name'] ?: 'Umum') ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                                $statusClass = 'bg-emerald-500';
                                $textClass = 'text-emerald-700';
                                if ($book['status'] === 'dipinjam') {
                                    $statusClass = 'bg-amber-500';
                                    $textClass = 'text-amber-700';
                                } elseif ($book['status'] === 'hilang_rusak') {
                                    $statusClass = 'bg-red-500';
                                    $textClass = 'text-red-700';
                                }
                            ?>
                            <div class="flex items-center space-x-1.5 font-heading">
                                <span class="w-2 h-2 <?= $statusClass ?> rounded-full"></span>
                                <span class="text-xs font-bold <?= $textClass ?>"><?= esc(ucfirst($book['status'])) ?></span>
                            </div>
                        </td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex justify-end space-x-2">
                                <a href="<?= base_url('admin/buku/edit/' . $book['id']) ?>" class="p-2 text-on-surface-variant hover:text-primary-900 transition-colors hover:bg-primary-50 rounded-lg"><span class="material-symbols-outlined">edit</span></a>
                                <form action="<?= base_url('admin/buku/delete/' . $book['id']) ?>" method="post" onsubmit="return confirm('Hapus buku ini?');" class="inline">
                                    <button type="submit" class="p-2 text-on-surface-variant hover:text-red-500 transition-colors hover:bg-red-50 rounded-lg"><span class="material-symbols-outlined">delete</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center text-on-surface-variant italic">Belum ada koleksi buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
