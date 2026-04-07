<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex justify-between items-end mb-12">
    <div class="space-y-2">
        <div class="flex items-center space-x-2 text-gold-500 font-bold text-sm tracking-widest uppercase font-heading">
            <span class="h-px w-8 bg-gold-500"></span>
            <span>Manajemen Arsip</span>
        </div>
        <h2 class="text-4xl font-extrabold text-primary-900 tracking-tight leading-none font-heading"><?= esc($title) ?></h2>
        <p class="text-on-surface-variant max-w-lg leading-relaxed font-body">Kelola publikasi gambar untuk kegiatan, infografis, dan poster Masjid.</p>
    </div>
    <button onclick="document.getElementById('uploadModal').classList.remove('hidden')" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-8 py-4 rounded-xl font-bold flex items-center space-x-3 shadow-xl shadow-primary-900/20 hover:scale-105 transition-transform font-heading">
        <span class="material-symbols-outlined">add_photo_alternate</span>
        <span>Upload Gambar</span>
    </button>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl mb-6 border border-emerald-100 font-semibold text-center">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
    <?php if (!empty($images)): ?>
        <?php foreach ($images as $img): ?>
        <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden group shadow-sm">
            <div class="aspect-video bg-primary-50 relative">
                <img src="<?= base_url($img['file_path']) ?>" alt="<?= esc($img['title']) ?>" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <form action="<?= base_url('admin/arsip/gambar/delete/' . $img['id']) ?>" method="post" onsubmit="return confirm('Hapus gambar ini?');">
                        <button type="submit" class="bg-red-500 text-white p-3 rounded-full hover:bg-red-600 transition-colors shadow-lg">
                            <span class="material-symbols-outlined font-bold">delete</span>
                        </button>
                    </form>
                </div>
                <span class="absolute top-2 left-2 bg-gold-500 text-white text-[10px] uppercase font-bold px-2 py-1 rounded shadow-sm"><?= esc($img['category']) ?></span>
            </div>
            <div class="p-4">
                <h3 class="font-bold text-primary-900 truncate mb-1"><?= esc($img['title']) ?></h3>
                <p class="text-xs text-on-surface-variant truncate"><?= esc($img['description']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full text-center py-20 text-on-surface-variant italic">Belum ada gambar yang diupload.</div>
    <?php endif; ?>
</div>

<!-- Upload Modal -->
<div id="uploadModal" class="fixed inset-0 z-50 bg-primary-900/50 backdrop-blur-sm hidden flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-lg w-full outline-none transform transition-transform">
        <div class="flex justify-between items-center mb-6 border-b border-outline-variant/10 pb-4">
            <h3 class="text-2xl font-bold font-heading text-primary-900">Upload Gambar</h3>
            <button onclick="document.getElementById('uploadModal').classList.add('hidden')" class="text-on-surface-variant hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="<?= base_url('admin/arsip/gambar/store') ?>" method="post" enctype="multipart/form-data" class="space-y-4 relative z-50 pointer-events-auto">
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Judul Gambar *</label>
                <input type="text" name="title" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Kategori *</label>
                <select name="category" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none" required>
                    <option value="kegiatan">Kegiatan</option>
                    <option value="infografis">Infografis</option>
                    <option value="poster">Poster</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Pilih File *</label>
                <input type="file" name="file" accept="image/*" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-primary-100 file:text-primary-900" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Deskripsi Singkat</label>
                <textarea name="description" rows="2" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none"></textarea>
            </div>
            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-primary-900 text-white font-bold px-6 py-2 rounded-xl shadow-lg hover:bg-gold-500 transition-colors">Upload</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
