<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex justify-between items-end mb-12">
    <div class="space-y-2">
        <div class="flex items-center space-x-2 text-gold-500 font-bold text-sm tracking-widest uppercase font-heading">
            <span class="h-px w-8 bg-gold-500"></span>
            <span>Inventory Management</span>
        </div>
        <h2 class="text-4xl font-extrabold text-primary-900 tracking-tight leading-none font-heading"><?= esc($title) ?></h2>
        <p class="text-on-surface-variant max-w-lg leading-relaxed font-body">Silakan lengkapi data buku di bawah ini.</p>
    </div>
    <a href="<?= base_url('admin/buku') ?>" class="bg-white border border-outline-variant/30 text-primary-900 px-6 py-3 rounded-xl font-bold flex items-center space-x-2 hover:bg-primary-50 transition-colors">
        <span class="material-symbols-outlined">arrow_back</span>
        <span>Kembali</span>
    </a>
</div>

<div class="bg-white rounded-3xl border border-outline-variant/10 shadow-sm p-8">
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-100">
            <ul class="list-disc pl-5">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/buku/' . (isset($book) ? 'update/' . $book['id'] : 'store')) ?>" method="post" enctype="multipart/form-data" class="space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Judul Buku *</label>
                <input type="text" name="title" value="<?= set_value('title', $book['title'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Penulis *</label>
                <input type="text" name="author" value="<?= set_value('author', $book['author'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Penerbit</label>
                <input type="text" name="publisher" value="<?= set_value('publisher', $book['publisher'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Tahun Terbit</label>
                <input type="number" name="year" value="<?= set_value('year', $book['year'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">ISBN</label>
                <input type="text" name="isbn" value="<?= set_value('isbn', $book['isbn'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Kategori</label>
                <select name="category_id" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= set_select('category_id', $cat['id'], (isset($book['category_id']) && $book['category_id'] == $cat['id'])) ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Lokasi Rak</label>
                <input type="text" name="shelf_location" value="<?= set_value('shelf_location', $book['shelf_location'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Status</label>
                <select name="status" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
                    <option value="tersedia" <?= set_select('status', 'tersedia', (isset($book['status']) && $book['status'] == 'tersedia')) ?>>Tersedia</option>
                    <option value="dipinjam" <?= set_select('status', 'dipinjam', (isset($book['status']) && $book['status'] == 'dipinjam')) ?>>Dipinjam</option>
                    <option value="hilang_rusak" <?= set_select('status', 'hilang_rusak', (isset($book['status']) && $book['status'] == 'hilang_rusak')) ?>>Hilang/Rusak</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-primary-900 mb-2">Deskripsi Ringkas</label>
            <textarea name="description" rows="4" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all"><?= set_value('description', $book['description'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-primary-900 mb-2">Upload Cover Buku</label>
            <?php if (isset($book['cover_image']) && $book['cover_image']): ?>
                <div class="mb-4">
                    <img src="<?= base_url($book['cover_image']) ?>" alt="Cover" class="w-32 h-48 object-cover border border-outline-variant/20 rounded-xl">
                </div>
            <?php endif; ?>
            <input type="file" name="cover_image" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-100 file:text-primary-900 hover:file:bg-primary-200 transition-all">
            <p class="text-xs text-on-surface-variant mt-2">Format: JPG, PNG. Rekomendasi rasio 3:4.</p>
        </div>

        <div class="pt-6 border-t border-outline-variant/10 flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-8 py-3 rounded-xl font-bold flex items-center space-x-2 shadow-xl shadow-primary-900/20 hover:scale-[1.02] transition-transform">
                <span class="material-symbols-outlined">save</span>
                <span>Simpan Buku</span>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
