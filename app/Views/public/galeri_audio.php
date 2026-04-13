<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="max-w-7xl mx-auto px-6 md:px-12 pt-32 pb-20" x-data="{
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
    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 mb-8 text-sm font-medium text-on-surface-variant font-heading">
        <a class="hover:text-primary-700 transition-colors" href="<?= base_url('/') ?>">Beranda</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-gold-500">Galeri Audio</span>
    </nav>

    <!-- Page Title -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-12">
        <div>
            <h1 class="text-5xl font-extrabold tracking-tight text-primary-900 mb-4 leading-tight font-heading">Galeri Audio</h1>
            <p class="max-w-2xl text-on-surface-variant leading-relaxed opacity-80 font-body">Kumpulan rekaman suara berharga, mulai dari lantunan ayat suci hingga kajian mendalam dari para ulama terkemuka.</p>
        </div>
        <div class="flex gap-2 flex-wrap font-heading">
            <a href="<?= base_url('arsip/audio') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= empty($filter) ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Semua</a>
            <a href="<?= base_url('arsip/audio?category=murottal') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= ($filter ?? '') === 'murottal' ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Murottal</a>
            <a href="<?= base_url('arsip/audio?category=kajian') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= ($filter ?? '') === 'kajian' ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Kajian</a>
            <a href="<?= base_url('arsip/audio?category=podcast') ?>" class="px-5 py-2 rounded-lg text-sm font-semibold <?= ($filter ?? '') === 'podcast' ? 'bg-primary-900 text-white' : 'bg-primary-50 text-on-surface-variant hover:bg-primary-100' ?> transition-all">Podcast</a>
        </div>
    </div>

    <!-- Search Section -->
    <section class="mb-12 max-w-2xl">
        <form method="get" action="<?= base_url('arsip/audio') ?>">
            <?php if (!empty($filter)): ?>
                <input type="hidden" name="category" value="<?= esc($filter) ?>">
            <?php endif; ?>
            <div class="relative group">
                <input name="search" value="<?= esc($search ?? '') ?>" class="w-full bg-primary-50 border-b-2 border-outline-variant focus:border-gold-500 transition-all outline-none py-4 px-12 font-body text-lg rounded-t-lg" placeholder="Cari judul, pemateri, atau deskripsi audio..." type="text"/>
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary-900/40">search</span>
                <?php if (!empty($search)): ?>
                    <a href="<?= base_url('arsip/audio' . (!empty($filter) ? '?category=' . $filter : '')) ?>" class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-red-500 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <!-- Audio List -->
    <div class="grid gap-6">
        <?php if (!empty($audios)): ?>
            <?php foreach ($audios as $aud): ?>
            <div class="bg-white p-6 md:p-8 rounded-xl flex flex-col md:flex-row gap-8 items-center border border-outline-variant/15 hover:border-gold-500/20 transition-all group shadow-sm">
                <div class="relative w-full md:w-32 h-32 flex-shrink-0 rounded-lg overflow-hidden bg-primary-900">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="material-symbols-outlined text-gold-500 text-4xl" style="font-variation-settings: 'FILL' 1;">graphic_eq</span>
                    </div>
                </div>
                <div class="flex-1 w-full">
                    <div class="flex flex-col md:flex-row md:items-start justify-between mb-6">
                        <div>
                            <div class="flex items-center gap-2 mb-1 font-heading">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-gold-500 px-2 py-0.5 bg-gold-100 rounded"><?= esc(ucfirst($aud['category'] ?? 'Audio')) ?></span>
                            </div>
                            <h3 class="text-2xl font-bold text-primary-900 mb-1 font-heading"><?= esc($aud['title']) ?></h3>
                            <p class="text-sm font-medium text-on-surface-variant font-body"><?= esc($aud['narrator'] ?? '') ?></p>
                        </div>
                    </div>
                    <!-- Audio Player Logic -->
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <button @click="playAudio(<?= htmlspecialchars(json_encode($aud)) ?>)" 
                                class="w-12 h-12 flex items-center justify-center rounded-full bg-primary-900 text-white hover:scale-105 transition-transform group-hover:bg-gold-500 group-hover:text-primary-900">
                            <span class="material-symbols-outlined" 
                                  style="font-variation-settings: 'FILL' 1;"
                                  x-text="audioSrc === '<?= str_starts_with($aud['file_path'], 'http') ? $aud['file_path'] : base_url($aud['file_path']) ?>' && audioIsPlaying ? 'pause' : 'play_arrow'"></span>
                        </button>
                        <div class="flex-1 w-full h-1 bg-primary-100 rounded-full relative">
                            <div class="absolute left-0 top-0 h-full bg-gold-500 rounded-full" 
                                 :style="audioSrc === '<?= str_starts_with($aud['file_path'], 'http') ? $aud['file_path'] : base_url($aud['file_path']) ?>' ? 'width: 100%; transition: width 0.3s ease;' : 'width: 0%'"
                                 x-show="audioSrc === '<?= str_starts_with($aud['file_path'], 'http') ? $aud['file_path'] : base_url($aud['file_path']) ?>' && audioIsPlaying"></div>
                        </div>
                        <div class="text-xs font-bold text-on-surface-variant font-heading"><?= esc($aud['duration'] ?? '00:00') ?></div>
                        <?php if (!empty($aud['file_path'])): ?>
                        <a href="<?= str_starts_with($aud['file_path'], 'http') ? $aud['file_path'] : base_url($aud['file_path']) ?>" download class="flex items-center gap-2 px-4 py-2 bg-primary-50 text-primary-900 rounded-lg text-sm font-bold hover:bg-primary-100 transition-colors font-heading">
                            <span class="material-symbols-outlined text-lg">download</span>
                            Unduh
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-20 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl text-primary-500/20 mb-4 block">headphones_off</span>
                <p class="text-lg">Belum ada audio yang diupload.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Global Audio Player -->
    <template x-teleport="body">
        <div x-show="audioActive" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="fixed bottom-0 left-0 right-0 z-[90] bg-white border-t border-outline-variant/20 shadow-[0_-8px_30px_rgba(0,0,0,0.12)] p-4 md:p-6 glass-nav">
            
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-4 md:gap-8">
                <!-- Info -->
                <div class="flex items-center gap-4 w-full md:w-1/3">
                    <div class="w-12 h-12 bg-primary-900 rounded-lg flex items-center justify-center flex-shrink-0 animate-pulse" x-show="audioIsPlaying">
                        <span class="material-symbols-outlined text-gold-500">graphic_eq</span>
                    </div>
                    <div class="w-12 h-12 bg-primary-900 rounded-lg flex items-center justify-center flex-shrink-0" x-show="!audioIsPlaying">
                        <span class="material-symbols-outlined text-gold-500">music_note</span>
                    </div>
                    <div class="overflow-hidden">
                        <h5 class="font-heading font-bold text-primary-900 truncate" x-text="audioTitle"></h5>
                        <p class="text-xs text-on-surface-variant truncate" x-text="audioNarrator"></p>
                    </div>
                </div>

                <!-- Controls -->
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
                
                <div class="hidden md:block md:w-1/6"></div>
            </div>
        </div>
    </template>
</main>
<?= $this->endSection() ?>
