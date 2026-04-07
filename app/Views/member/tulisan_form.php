<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>
<div class="p-12 max-w-5xl mx-auto w-full flex-1">
    <!-- Breadcrumbs & Title -->
    <div class="mb-10">
        <nav class="flex gap-2 text-xs font-semibold uppercase tracking-wider text-gold-500 mb-4 font-heading">
            <a href="<?= base_url('member/dashboard') ?>">Dashboard</a>
            <span>/</span>
            <a href="<?= base_url('member/tulisan') ?>">Tulisan Saya</a>
            <span>/</span>
            <span><?= isset($tulisan) ? 'Edit' : 'Buat Baru' ?></span>
        </nav>
        <h2 class="text-5xl font-extrabold font-heading tracking-tight text-primary-900 leading-tight"><?= isset($tulisan) ? 'Edit Tulisan' : 'Buat Tulisan Baru' ?></h2>
        <p class="text-on-surface-variant mt-3 max-w-2xl font-body">Kontribusikan pemikiran, kajian, atau naskah Anda ke dalam arsip digital Masjid Jami Nailul Maram. Setiap tulisan akan melalui proses moderasi.</p>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-50 text-red-600 p-6 rounded-xl mb-8 border border-red-100 font-medium">
            <ul class="list-disc pl-5 space-y-1">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl p-10 space-y-12 border border-outline-variant/10 shadow-sm" x-data="{ contentType: '<?= isset($tulisan) ? $tulisan['content_type'] : 'artikel' ?>' }">
        <form action="<?= isset($tulisan) ? base_url('member/tulisan/update/' . $tulisan['id']) : base_url('member/tulisan/store') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <!-- Title Input -->
            <div class="space-y-2 mb-12">
                <label class="block text-[0.75rem] font-semibold text-primary-700 uppercase tracking-widest font-heading">Judul Tulisan *</label>
                <input name="judul" value="<?= old('judul', $tulisan['title'] ?? '') ?>" class="w-full text-2xl font-bold font-heading py-4 border-b border-outline-variant/30 border-t-0 border-x-0 focus:ring-0 focus:border-gold-500 transition-all placeholder:text-slate-300" placeholder="Masukkan judul kajian atau artikel Anda..." type="text" required/>
            </div>

            <!-- Secondary Metadata Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-12">
                <div class="space-y-3">
                    <label class="block text-[0.75rem] font-semibold text-primary-700 uppercase tracking-widest font-heading">Kategori *</label>
                    <select name="kategori" class="w-full bg-transparent py-3 border-b border-outline-variant/30 border-t-0 border-x-0 focus:ring-0 focus:border-gold-500 font-medium" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= old('kategori', $tulisan['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-4">
                    <label class="block text-[0.75rem] font-semibold text-primary-700 uppercase tracking-widest font-heading">Tipe Konten</label>
                    <div class="flex gap-8 items-center pt-2">
                        <?php if (isset($tulisan)): ?>
                            <!-- Type cannot be changed on edit as it affects table structure/files -->
                            <div class="flex items-center gap-2 text-primary-900 font-bold font-heading">
                                <span class="material-symbols-outlined"><?= $tulisan['content_type'] === 'artikel' ? 'article' : 'picture_as_pdf' ?></span>
                                <span class="uppercase tracking-wider"><?= ucfirst($tulisan['content_type']) ?></span>
                                <input type="hidden" name="tipe" value="<?= $tulisan['content_type'] ?>">
                            </div>
                        <?php else: ?>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="radio" name="tipe" value="artikel" x-model="contentType" class="w-5 h-5 text-primary-700 focus:ring-primary-500 border-outline-variant"/>
                                <span class="font-semibold text-on-surface group-hover:text-primary-900 transition-colors">Tulis Artikel</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="radio" name="tipe" value="pdf" x-model="contentType" class="w-5 h-5 text-primary-700 focus:ring-primary-500 border-outline-variant"/>
                                <span class="font-semibold text-on-surface group-hover:text-primary-900 transition-colors">Upload PDF</span>
                            </label>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Thumbnail Upload -->
            <div class="space-y-4 mb-12">
                <label class="block text-[0.75rem] font-semibold text-primary-700 uppercase tracking-widest font-heading">Thumbnail Gambar (Opsional)</label>
                <div class="flex items-center gap-8">
                    <?php if (isset($tulisan['thumbnail']) && $tulisan['thumbnail']): ?>
                        <div class="w-32 h-32 rounded-xl overflow-hidden border border-outline-variant/30 flex-shrink-0">
                            <img src="<?= base_url($tulisan['thumbnail']) ?>" class="w-full h-full object-cover" alt="Current Thumbnail">
                        </div>
                    <?php endif; ?>
                    <div class="flex-1">
                        <input type="file" name="thumbnail" accept="image/*" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-primary-900 file:text-white cursor-pointer"/>
                        <p class="text-xs text-on-surface-variant mt-2 font-medium">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                    </div>
                </div>
            </div>

            <!-- Rich Text Editor -->
            <div x-show="contentType === 'artikel'" class="space-y-4 mb-12">
                <label class="block text-[0.75rem] font-semibold text-primary-700 uppercase tracking-widest font-heading">Konten Artikel</label>
                <div class="border border-outline-variant/30 rounded-xl overflow-hidden shadow-inner bg-primary-50/10">
                    <textarea name="konten" id="editor" class="w-full min-h-[400px] p-8 border-none focus:ring-0 font-body text-lg leading-relaxed placeholder:text-slate-300"><?= old('konten', $tulisan['content'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Upload PDF Section -->
            <div x-show="contentType === 'pdf'" class="space-y-4 mb-12" x-cloak x-data="{ fileName: '' }">
                <label class="block text-[0.75rem] font-semibold text-primary-700 uppercase tracking-widest font-heading">
                    Upload Berkas PDF <?= !isset($tulisan) ? '*' : '' ?>
                </label>
                <?php if (isset($tulisan['pdf_file']) && $tulisan['pdf_file']): ?>
                    <div class="flex items-center gap-4 p-4 bg-primary-50 rounded-xl mb-4 border border-primary-100">
                        <span class="material-symbols-outlined text-red-500 text-3xl">picture_as_pdf</span>
                        <div class="flex-1 overflow-hidden">
                            <p class="font-bold text-primary-900 truncate"><?= basename($tulisan['pdf_file']) ?></p>
                            <p class="text-xs text-on-surface-variant font-medium">Berkas saat ini tersimpan.</p>
                        </div>
                        <a href="<?= base_url($tulisan['pdf_file']) ?>" target="_blank" class="text-primary-700 hover:text-primary-900 font-bold text-sm">Lihat PDF</a>
                    </div>
                <?php endif; ?>
                <div class="border-2 border-dashed border-outline-variant rounded-2xl p-12 flex flex-col items-center justify-center bg-primary-50/50 hover:bg-primary-50 transition-colors group cursor-pointer relative">
                    <input type="file" name="pdf_file" class="absolute inset-0 opacity-0 cursor-pointer" accept=".pdf" 
                           @change="fileName = $event.target.files[0].name" <?= !isset($tulisan) ? 'required' : '' ?> 
                           :required="contentType === 'pdf' && <?= !isset($tulisan) ? 'true' : 'false' ?>"/>
                    
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-primary-900 text-3xl" x-text="fileName ? 'check_circle' : 'cloud_upload'"></span>
                    </div>
                    
                    <p class="font-bold text-primary-900 mb-1" x-text="fileName ? fileName : '<?= isset($tulisan) ? 'Ganti berkas PDF di sini' : 'Drag & drop PDF di sini atau klik untuk upload' ?>'"></p>
                    <p class="text-sm text-on-surface-variant" x-show="!fileName">Ukuran maksimal file: 10MB</p>
                    <button type="button" x-show="fileName" @click.stop="fileName = ''; $el.previousElementSibling.value = ''" class="mt-4 text-xs font-bold text-red-500 hover:text-red-700">Batalkan pilihan</button>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row justify-end items-center gap-6 pt-8 border-t border-outline-variant/10">
                <button type="submit" name="action" value="draft" class="text-on-surface-variant font-bold hover:text-primary-900 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined">drafts</span>
                    <?= (isset($tulisan) && $tulisan['status'] === 'draft') ? 'Simpan sebagai Draft' : 'Simpan ke Draft' ?>
                </button>
                <button type="submit" name="action" value="publish" class="bg-primary-900 text-white px-10 py-4 rounded-xl font-bold flex items-center gap-3 shadow-xl shadow-primary-900/20 hover:scale-[1.02] active:scale-95 transition-all">
                    <span class="material-symbols-outlined">send</span>
                    <?= isset($tulisan) ? 'Simpan Perubahan' : 'Kirim untuk Review' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo' ]
        })
        .catch(error => {
            console.error(error);
        });
</script>
<?= $this->endSection() ?>
