<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div x-data="{
    // Audio Player State
    audioActive: false,
    audioSrc: '',
    audioTitle: '',
    audioNarrator: '',
    audioIsPlaying: false,
    
    // Audio Player Methods
    playAudio(audio) {
        const fullUrl = audio.file_path.startsWith('http') ? audio.file_path : '<?= base_url() ?>' + audio.file_path;
        if (this.audioSrc === fullUrl) {
            this.toggleAudio();
        } else {
            this.audioSrc = fullUrl;
            this.audioTitle = audio.title;
            this.audioNarrator = audio.narrator || 'Tanpa Narator';
            this.audioActive = true;
            this.$nextTick(() => {
                this.$refs.audioElement.play();
                this.audioIsPlaying = true;
            });
        }
    },
    toggleAudio() {
        if (this.audioIsPlaying) {
            this.$refs.audioElement.pause();
            this.audioIsPlaying = false;
        } else {
            this.$refs.audioElement.play();
            this.audioIsPlaying = true;
        }
    }
}">
<div class="flex justify-between items-end mb-12">
    <div class="space-y-2">
        <div class="flex items-center space-x-2 text-gold-500 font-bold text-sm tracking-widest uppercase font-heading">
            <span class="h-px w-8 bg-gold-500"></span>
            <span>Manajemen Arsip</span>
        </div>
        <h2 class="text-4xl font-extrabold text-primary-900 tracking-tight leading-none font-heading"><?= esc($title) ?></h2>
        <p class="text-on-surface-variant max-w-lg leading-relaxed font-body">Kelola koleksi audio murottal, kajian rutin, dan podcast Islami.</p>
    </div>
    <button onclick="document.getElementById('uploadModal').classList.remove('hidden')" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-8 py-4 rounded-xl font-bold flex items-center space-x-3 shadow-xl shadow-primary-900/20 hover:scale-105 transition-transform font-heading">
        <span class="material-symbols-outlined">library_music</span>
        <span>Upload Audio</span>
    </button>
</div>

<!-- Filter Section ... (omitted for brevity in replacement, but I will provide full content below) -->


<!-- Filter Section -->
<div class="bg-white p-6 rounded-2xl border border-outline-variant/10 shadow-sm mb-8 flex flex-col md:flex-row gap-4 items-center justify-between">
    <form action="<?= base_url('admin/arsip/audio') ?>" method="get" class="flex flex-col md:flex-row gap-4 w-full">
        <div class="flex-1">
            <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari judul atau pemateri..." class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all">
        </div>
        <div class="w-full md:w-48">
            <select name="category" onchange="this.form.submit()" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all">
                <option value="">Semua Kategori</option>
                <option value="murottal" <?= ($filter ?? '') === 'murottal' ? 'selected' : '' ?>>Murottal</option>
                <option value="kajian" <?= ($filter ?? '') === 'kajian' ? 'selected' : '' ?>>Kajian Rutin</option>
                <option value="podcast" <?= ($filter ?? '') === 'podcast' ? 'selected' : '' ?>>Podcast</option>
                <option value="lainnya" <?= ($filter ?? '') === 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
            </select>
        </div>
        <button type="submit" class="bg-primary-900 text-white px-6 py-2 rounded-xl font-bold hover:bg-gold-500 transition-colors">Filter</button>
        <?php if (!empty($search) || !empty($filter)): ?>
            <a href="<?= base_url('admin/arsip/audio') ?>" class="flex items-center justify-center px-4 py-2 text-on-surface-variant hover:text-red-500 transition-colors">Reset</a>
        <?php endif; ?>
    </form>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl mb-6 border border-emerald-100 font-semibold text-center">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('errors')): ?>
    <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-100 text-sm">
        <ul class="list-disc pl-5">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php if (!empty($audios)): ?>
        <?php foreach ($audios as $aud): ?>
        <div class="bg-white p-6 rounded-2xl border border-outline-variant/10 shadow-sm flex items-center justify-between group hover:border-gold-500/30 transition-colors">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-primary-50 rounded-xl flex items-center justify-center text-primary-900 group-hover:bg-primary-900 group-hover:text-gold-500 transition-colors">
                    <span class="material-symbols-outlined text-3xl">graphic_eq</span>
                </div>
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[10px] bg-gold-50 text-gold-600 uppercase font-bold tracking-widest px-2 py-0.5 rounded"><?= esc($aud['category']) ?></span>
                        <span class="text-xs text-on-surface-variant font-bold"><?= esc($aud['duration'] ?? '-') ?></span>
                    </div>
                    <h3 class="font-bold text-primary-900 text-lg leading-tight truncate max-w-xs font-heading"><?= esc($aud['title']) ?></h3>
                    <p class="text-sm text-on-surface-variant">Oleh: <?= esc($aud['narrator'] ?? '-') ?></p>
                </div>
            </div>
            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <!-- Play button -->
                <button @click="playAudio(<?= htmlspecialchars(json_encode($aud)) ?>)" class="w-10 h-10 rounded-full bg-primary-50 hover:bg-primary-100 flex items-center justify-center text-primary-900 transition-colors">
                    <span class="material-symbols-outlined" x-text="audioSrc === '<?= str_starts_with($aud['file_path'], 'http') ? $aud['file_path'] : base_url($aud['file_path']) ?>' && audioIsPlaying ? 'pause' : 'play_arrow'"></span>
                </button>
                <form action="<?= base_url('admin/arsip/audio/delete/' . $aud['id']) ?>" method="post" onsubmit="return confirm('Hapus audio ini?');">
                    <button type="submit" class="w-10 h-10 rounded-full bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-600 transition-colors">
                        <span class="material-symbols-outlined">delete_forever</span>
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full py-20 text-center text-on-surface-variant border-2 border-dashed border-outline-variant/20 rounded-2xl">
            Belum ada audio yang diupload.
        </div>
    <?php endif; ?>
</div>

<!-- Global Audio Player (Hidden by default) -->
<template x-teleport="body">
    <div x-show="audioActive" 
         class="fixed bottom-0 left-0 right-0 z-[100] bg-white border-t border-outline-variant/20 shadow-2xl p-4 md:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full">
        
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-4 md:gap-8">
            <div class="flex items-center gap-4 w-full md:w-1/3">
                <div class="w-12 h-12 bg-primary-900 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-gold-500 animate-pulse" x-show="audioIsPlaying">graphic_eq</span>
                    <span class="material-symbols-outlined text-gold-500" x-show="!audioIsPlaying">music_note</span>
                </div>
                <div class="overflow-hidden">
                    <h5 class="font-heading font-bold text-primary-900 truncate" x-text="audioTitle"></h5>
                    <p class="text-xs text-on-surface-variant truncate" x-text="audioNarrator"></p>
                </div>
            </div>

            <div class="flex flex-col items-center gap-2 w-full md:w-1/2">
                <audio x-ref="audioElement" 
                       :src="audioSrc" 
                       @play="audioIsPlaying = true" 
                       @pause="audioIsPlaying = false"
                       @ended="audioIsPlaying = false"
                       class="w-full h-8" controls></audio>
                <div class="flex items-center gap-4">
                    <button @click="toggleAudio()" class="w-10 h-10 rounded-full bg-primary-700 text-white flex items-center justify-center hover:bg-primary-900 transition-colors shadow-lg">
                        <span class="material-symbols-outlined" x-text="audioIsPlaying ? 'pause' : 'play_arrow'"></span>
                    </button>
                    <button @click="audioActive = false; $refs.audioElement.pause();" class="text-on-surface-variant hover:text-red-500 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<!-- Upload Modal -->
<div id="uploadModal" class="fixed inset-0 z-50 bg-primary-900/50 backdrop-blur-sm hidden flex items-center justify-center" x-data="{ category: 'murottal' }">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-lg w-full outline-none transform transition-transform">
        <div class="flex justify-between items-center mb-6 border-b border-outline-variant/10 pb-4">
            <h3 class="text-2xl font-bold font-heading text-primary-900">Upload File Audio</h3>
            <button onclick="document.getElementById('uploadModal').classList.add('hidden')" class="text-on-surface-variant hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined font-bold">close</span>
            </button>
        </div>
        <form action="<?= base_url('admin/arsip/audio/store') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-1">Judul Audio *</label>
                <input type="text" name="title" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-1">Kategori *</label>
                    <select name="category" x-model="category" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all" required>
                        <option value="murottal">Murottal</option>
                        <option value="kajian">Kajian Rutin</option>
                        <option value="podcast">Podcast</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-1">Pemateri/Qori</label>
                    <input type="text" name="narrator" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all">
                </div>
            </div>
            
            <div x-show="category === 'murottal'">
                <label class="block text-sm font-bold text-primary-900 mb-1">Link Dropbox *</label>
                <input type="text" name="dropbox_link" placeholder="Contoh: https://www.dropbox.com/scl/fi/.../file.mp3?dl=0" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all" :required="category === 'murottal'">
                <p class="text-xs text-on-surface-variant mt-1 italic">Khusus murottal, sertakan link Dropbox file audio yang sudah diset public.</p>
            </div>

            <div x-show="category !== 'murottal'">
                <label class="block text-sm font-bold text-primary-900 mb-1">Pilih File Audio (MP3/WAV) *</label>
                <input type="file" name="file" accept="audio/*" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-3 py-1.5 file:mr-2 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-primary-100 file:text-primary-900 file:cursor-pointer" :required="category !== 'murottal'">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-1">Durasi</label>
                    <input type="text" name="duration" placeholder="00:00" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all">
                </div>
            </div>
            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white font-bold px-8 py-2.5 rounded-xl shadow-lg hover:shadow-primary-900/30 transition-all hover:-translate-y-0.5 shadow-gold-500 flex items-center gap-2">
                    <span class="material-symbols-outlined">upload</span> Simpan Audio
                </button>
            </div>
        </form>
    </div>
</div>
</div>
<?= $this->endSection() ?>
