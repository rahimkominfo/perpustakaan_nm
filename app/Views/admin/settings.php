<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex justify-between items-end mb-12">
    <div class="space-y-2">
        <div class="flex items-center space-x-2 text-gold-500 font-bold text-sm tracking-widest uppercase font-heading">
            <span class="h-px w-8 bg-gold-500"></span>
            <span>Konfigurasi Global</span>
        </div>
        <h2 class="text-4xl font-extrabold text-primary-900 tracking-tight leading-none font-heading"><?= esc($title) ?></h2>
        <p class="text-on-surface-variant max-w-lg leading-relaxed font-body">Sesuaikan nama identitas, deskripsi web, dan kontak sosial media Perpustakaan.</p>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl mb-6 border border-emerald-100 font-semibold text-center shadow-sm">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-3xl border border-outline-variant/10 shadow-sm overflow-hidden">
    <form action="<?= base_url('admin/settings/update') ?>" method="post">
        
        <div class="grid grid-cols-1 md:grid-cols-2">
            <!-- Kolom Kiri: Info Utama -->
            <div class="p-8 border-b md:border-b-0 md:border-r border-outline-variant/10 space-y-6">
                <div>
                    <div class="flex items-center space-x-2 text-primary-900 mb-4">
                        <span class="material-symbols-outlined">title</span>
                        <h3 class="font-bold text-lg font-heading">Informasi Utama</h3>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-2">Nama Sistem / Web *</label>
                    <input type="text" name="app_name" value="<?= esc($settings['app_name'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-2">Deskripsi Singkat (Footer/Hero) *</label>
                    <textarea name="app_description" rows="4" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required><?= esc($settings['app_description'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-2">Teks Hak Cipta (Footer)</label>
                    <input type="text" name="footer_text" value="<?= esc($settings['footer_text'] ?? '') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
                </div>
            </div>

            <!-- Kolom Kanan: Kontak Sosial -->
            <div class="p-8 space-y-6 bg-primary-50/10">
                <div>
                    <div class="flex items-center space-x-2 text-primary-900 mb-4">
                        <span class="material-symbols-outlined">contact_page</span>
                        <h3 class="font-bold text-lg font-heading">Kontak & Sosial Media</h3>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">mail</span> Email
                    </label>
                    <input type="email" name="contact_email" value="<?= esc($settings['contact_email'] ?? '') ?>" class="w-full bg-white border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">call</span> WhatsApp / Telepon
                    </label>
                    <input type="text" name="contact_phone" value="<?= esc($settings['contact_phone'] ?? '') ?>" class="w-full bg-white border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">public</span> Tautan Facebook
                    </label>
                    <input type="url" name="contact_facebook" value="<?= esc($settings['contact_facebook'] ?? '') ?>" placeholder="https://facebook.com/..." class="w-full bg-white border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all">
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-outline-variant/10 bg-white flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-10 py-3.5 rounded-xl font-bold flex items-center space-x-2 shadow-xl shadow-primary-900/20 hover:scale-[1.02] transition-transform text-lg">
                <span class="material-symbols-outlined">save</span>
                <span>Simpan Pengaturan</span>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
