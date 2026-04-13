<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<header class="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary-100/30 to-primary-50 -z-10"></div>
    <div class="absolute inset-0 islamic-pattern opacity-10 -z-10"></div>
    <div class="max-w-7xl mx-auto px-8 text-center">
        <h1 class="font-heading text-5xl md:text-7xl font-extrabold tracking-tight text-primary-900 mb-4">
            Perpustakaan Digital & <br/>Ruang Arsip Terpadu
        </h1>
        <p class="font-heading text-2xl md:text-3xl font-semibold text-gold-500 mb-12">
            Masjid Jami Nailul Maram
        </p>
        <div class="max-w-2xl mx-auto flex flex-col md:flex-row gap-4 justify-center items-center">
            <a href="<?= base_url('katalog-buku') ?>" class="w-full md:w-auto px-8 py-4 bg-primary-700 text-white rounded-xl font-bold shadow-xl shadow-primary-900/20 hover:translate-y-[-2px] transition-transform flex items-center justify-center">
                Jelajahi Koleksi
            </a>
            <a href="<?= base_url('member/tulisan/create') ?>" class="w-full md:w-auto px-8 py-4 bg-white border border-outline-variant/30 text-primary-900 rounded-xl font-bold hover:bg-primary-50 transition-colors flex items-center justify-center">
                Mulai Berkontribusi
            </a>
        </div>
    </div>
</header>

<!-- Statistik Ringkas -->
<section class="max-w-7xl mx-auto px-8 -mt-10 mb-24">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
            <span class="block text-4xl font-extrabold text-primary-900 mb-2"><?= $stats['books'] ?? 0 ?></span>
            <span class="text-sm font-semibold text-gold-500 tracking-widest uppercase">Buku</span>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
            <span class="block text-4xl font-extrabold text-primary-900 mb-2"><?= $stats['tulisan'] ?? 0 ?></span>
            <span class="text-sm font-semibold text-gold-500 tracking-widest uppercase">Tulisan</span>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
            <span class="block text-4xl font-extrabold text-primary-900 mb-2"><?= $stats['videos'] ?? 0 ?></span>
            <span class="text-sm font-semibold text-gold-500 tracking-widest uppercase">Video</span>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-xl shadow-emerald-900/5 text-center border border-outline-variant/10">
            <span class="block text-4xl font-extrabold text-primary-900 mb-2"><?= $stats['audios'] ?? 0 ?></span>
            <span class="text-sm font-semibold text-gold-500 tracking-widest uppercase">Audio</span>
        </div>
    </div>
</section>

<!-- Tulisan Terbaru -->
<section class="max-w-7xl mx-auto px-8 mb-32">
    <div class="flex justify-between items-end mb-12">
        <div>
            <h2 class="font-heading text-3xl font-bold text-primary-900 mb-2">Tulisan Terbaru</h2>
            <div class="h-1 w-20 bg-gold-500"></div>
        </div>
        <a class="text-primary-700 font-semibold hover:underline underline-offset-8" href="<?= base_url('tulisan') ?>">Lihat Semua Tulisan</a>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
        <?php if (!empty($latest_tulisan)): ?>
            <?php foreach ($latest_tulisan as $t): ?>
            <article class="group bg-white rounded-xl overflow-hidden hover:translate-y-[-4px] transition-all duration-300 shadow-sm border border-outline-variant/10">
                <?php if (!empty($t['thumbnail'])): ?>
                    <img class="w-full h-48 object-cover" src="<?= base_url($t['thumbnail']) ?>" alt="<?= esc($t['title']) ?>"/>
                <?php else: ?>
                    <div class="w-full h-48 bg-gradient-to-br from-primary-100 to-primary-50 flex items-center justify-center">
                        <span class="material-symbols-outlined text-6xl text-primary-500/30">article</span>
                    </div>
                <?php endif; ?>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4 text-xs font-semibold text-on-surface-variant">
                        <span><?= date('d M Y', strtotime($t['published_at'] ?? $t['created_at'])) ?></span>
                        <span>•</span>
                        <span><?= esc($t['author_name'] ?? 'Anonim') ?></span>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-primary-900 mb-3 group-hover:text-gold-500 transition-colors line-clamp-2"><?= esc($t['title']) ?></h3>
                    <p class="text-on-surface-variant text-sm line-clamp-3 mb-6 leading-relaxed"><?= esc($t['excerpt'] ?? '') ?></p>
                    <a href="<?= base_url('tulisan/detail/' . $t['slug']) ?>" class="text-primary-700 font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all">
                        Baca Selengkapnya <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-3 text-center py-16 text-on-surface-variant">
                <span class="material-symbols-outlined text-5xl mb-4 text-primary-500/30">article</span>
                <p>Belum ada tulisan yang dipublikasikan.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Katalog Buku Terbaru -->
<section class="bg-primary-50 py-24 mb-32">
    <div class="max-w-7xl mx-auto px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="font-heading text-3xl font-bold text-primary-900 mb-2">Katalog Buku Terbaru</h2>
                <p class="text-on-surface-variant">Koleksi pustaka pilihan untuk memperdalam wawasan keislaman.</p>
            </div>
            <a href="<?= base_url('katalog-buku') ?>" class="p-3 rounded-full bg-white shadow-sm hover:shadow-md transition-shadow">
                <span class="material-symbols-outlined">chevron_right</span>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <?php if (!empty($latest_books)): ?>
                <?php foreach ($latest_books as $book): ?>
                <div class="bg-white p-4 rounded-xl shadow-lg shadow-emerald-900/5 group">
                    <div class="relative mb-4 overflow-hidden rounded-lg">
                        <?php if (!empty($book['cover_image'])): ?>
                            <img class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition-transform duration-500" src="<?= base_url($book['cover_image']) ?>" alt="<?= esc($book['title']) ?>"/>
                        <?php else: ?>
                            <div class="w-full aspect-[3/4] bg-gradient-to-br from-primary-100 to-primary-50 flex items-center justify-center">
                                <span class="material-symbols-outlined text-6xl text-primary-500/30">menu_book</span>
                            </div>
                        <?php endif; ?>
                        <?php
                            $badgeClass = 'bg-primary-700';
                            $badgeText = ucfirst($book['status']);
                            if ($book['status'] === 'dipinjam') { $badgeClass = 'bg-secondary'; }
                            elseif ($book['status'] === 'hilang_rusak') { $badgeClass = 'bg-red-500'; }
                        ?>
                        <span class="absolute top-2 right-2 <?= $badgeClass ?> text-white text-[10px] px-2 py-1 rounded-full font-bold uppercase tracking-tighter"><?= $badgeText ?></span>
                    </div>
                    <h4 class="font-heading font-bold text-primary-900 mb-1 truncate"><?= esc($book['title']) ?></h4>
                    <p class="text-xs text-on-surface-variant font-medium"><?= esc($book['author']) ?></p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-4 text-center py-12 text-on-surface-variant">Belum ada buku di katalog.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Arsip Media Terbaru (Tabs) -->
<section class="max-w-7xl mx-auto px-8 mb-40" x-data="{ 
    tab: 'video', 
    modalOpen: false, 
    videoSrc: '', 
    videoTitle: '', 
    videoType: '',
    // Audio Player State
    audioActive: false,
    audioSrc: '',
    audioTitle: '',
    audioNarrator: '',
    audioIsPlaying: false,
    
    openVideo(video) {
        this.videoTitle = video.title;
        if (video.video_url) {
            this.videoSrc = getYouTubeEmbedUrl(video.video_url);
            this.videoType = 'youtube';
        } else if (video.file_path) {
            this.videoSrc = '<?= base_url() ?>' + video.file_path;
            this.videoType = 'local';
        }
        this.modalOpen = true;
    },
    closeVideo() {
        this.modalOpen = false;
        this.videoSrc = '';
        this.videoTitle = '';
        this.videoType = '';
    },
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
    <div class="text-center mb-16">
        <h2 class="font-heading text-4xl font-bold text-primary-900 mb-4">Arsip Digital Terbaru</h2>
        <div class="flex justify-center gap-4 border-b border-outline-variant/20 max-w-md mx-auto">
            <button @click="tab = 'video'" :class="tab === 'video' ? 'text-gold-500 font-bold border-b-2 border-gold-500' : 'text-on-surface-variant hover:text-primary-900 font-semibold'" class="px-8 py-4 transition-all">Video</button>
            <button @click="tab = 'audio'" :class="tab === 'audio' ? 'text-gold-500 font-bold border-b-2 border-gold-500' : 'text-on-surface-variant hover:text-primary-900 font-semibold'" class="px-8 py-4 transition-all">Audio</button>
            <button @click="tab = 'gambar'" :class="tab === 'gambar' ? 'text-gold-500 font-bold border-b-2 border-gold-500' : 'text-on-surface-variant hover:text-primary-900 font-semibold'" class="px-8 py-4 transition-all">Gambar</button>
        </div>
    </div>
    
    <!-- Video Tab -->
    <div x-show="tab === 'video'" class="grid md:grid-cols-3 gap-8">
        <?php if (!empty($latest_videos)): ?>
            <?php foreach (array_slice($latest_videos, 0, 3) as $vid): ?>
            <div @click="openVideo(<?= htmlspecialchars(json_encode($vid)) ?>)" class="relative group cursor-pointer overflow-hidden rounded-xl">
                <?php if (!empty($vid['thumbnail'])): ?>
                    <img class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700" src="<?= base_url($vid['thumbnail']) ?>" alt="<?= esc($vid['title']) ?>"/>
                <?php else: ?>
                    <div class="w-full h-64 bg-gradient-to-br from-primary-900 to-primary-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-6xl text-white/30">videocam</span>
                    </div>
                <?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-white text-4xl">play_arrow</span>
                    </div>
                </div>
                <div class="absolute bottom-6 left-6 right-6">
                    <?php if (!empty($vid['duration'])): ?>
                        <span class="text-gold-100 text-xs font-bold uppercase mb-1 block"><?= esc($vid['duration']) ?></span>
                    <?php endif; ?>
                    <h4 class="text-white font-heading font-bold text-lg"><?= esc($vid['title']) ?></h4>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-3 py-20 text-center text-on-surface-variant italic">Belum ada video yang diupload.</div>
        <?php endif; ?>
    </div>

    <!-- Video Modal -->
    <template x-teleport="body">
        <div x-show="modalOpen" 
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="closeVideo()">
            
            <div class="relative w-full max-w-5xl bg-black rounded-2xl overflow-hidden shadow-2xl"
                 @click.away="closeVideo()">
                
                <!-- Close Button -->
                <button @click="closeVideo()" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-black/50 text-white flex items-center justify-center hover:bg-white hover:text-black transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>

                <div class="aspect-video w-full">
                    <template x-if="videoType === 'youtube'">
                        <iframe :src="videoSrc" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </template>
                    <template x-if="videoType === 'local'">
                        <video :src="videoSrc" class="w-full h-full" controls autoplay></video>
                    </template>
                </div>
                
                <div class="p-6 bg-primary-900 text-white">
                    <h3 class="font-heading text-xl font-bold" x-text="videoTitle"></h3>
                </div>
            </div>
        </div>
    </template>

    <!-- Audio Tab -->
    <div x-show="tab === 'audio'" class="grid md:grid-cols-3 gap-8">
        <?php if (!empty($latest_audios)): ?>
            <?php foreach (array_slice($latest_audios, 0, 3) as $aud): ?>
            <div class="bg-white p-6 rounded-xl border border-outline-variant/10 shadow-sm hover:border-primary-500 transition-colors group">
                <div class="flex items-center gap-4 mb-4">
                    <button @click="playAudio(<?= htmlspecialchars(json_encode($aud)) ?>)" 
                            class="w-12 h-12 rounded-lg bg-primary-900 flex items-center justify-center flex-shrink-0 group-hover:bg-gold-500 transition-colors">
                        <span class="material-symbols-outlined text-gold-500 group-hover:text-primary-900" 
                              style="font-variation-settings: 'FILL' 1;"
                              x-text="audioSrc === '<?= str_starts_with($aud['file_path'], 'http') ? $aud['file_path'] : base_url($aud['file_path']) ?>' && audioIsPlaying ? 'pause' : 'play_arrow'"></span>
                    </button>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gold-500 bg-gold-100 px-2 py-0.5 rounded"><?= esc(ucfirst($aud['category'] ?? 'Audio')) ?></span>
                    </div>
                </div>
                <h4 class="font-heading font-bold text-primary-900 mb-1 line-clamp-1"><?= esc($aud['title']) ?></h4>
                <p class="text-xs text-on-surface-variant mb-3"><?= esc($aud['narrator'] ?? '') ?> <?= !empty($aud['duration']) ? '• ' . esc($aud['duration']) : '' ?></p>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-3 py-20 text-center text-on-surface-variant italic">Belum ada audio yang diupload.</div>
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
                           class="w-full h-8"></audio>
                    <div class="flex items-center gap-4">
                        <button @click="toggleAudio()" class="w-10 h-10 rounded-full bg-primary-700 text-white flex items-center justify-center hover:bg-primary-900 transition-colors shadow-lg">
                            <span class="material-symbols-outlined" x-text="audioIsPlaying ? 'pause' : 'play_arrow'"></span>
                        </button>
                        <button @click="audioActive = false; $refs.audioElement.pause();" class="text-on-surface-variant hover:text-red-500 transition-colors">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>
                </div>
                
                <!-- Extra/Empty -->
                <div class="hidden md:block md:w-1/6"></div>
            </div>
        </div>
    </template>

    <!-- Gambar Tab -->
    <div x-show="tab === 'gambar'" class="grid md:grid-cols-3 gap-8">
        <?php if (!empty($latest_images)): ?>
            <?php foreach (array_slice($latest_images, 0, 6) as $img): ?>
            <a href="<?= base_url($img['file_path']) ?>" class="glightbox group relative overflow-hidden rounded-xl aspect-video cursor-zoom-in" data-gallery="home-gallery" data-title="<?= esc($img['title']) ?>" data-description="<?= esc($img['description'] ?? '') ?>">
                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" src="<?= base_url($img['file_path']) ?>" alt="<?= esc($img['title']) ?>"/>
                <div class="absolute inset-0 bg-gradient-to-t from-primary-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <span class="text-gold-100 text-xs font-bold uppercase tracking-widest mb-1 font-heading"><?= esc(ucfirst($img['category'] ?? '')) ?></span>
                    <h4 class="text-white text-lg font-bold font-heading"><?= esc($img['title']) ?></h4>
                </div>
            </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-3 py-20 text-center text-on-surface-variant italic">Belum ada gambar yang diupload.</div>
        <?php endif; ?>
    </div>
</section>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script>
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        autoplayVideos: true
    });

    function getYouTubeEmbedUrl(url) {
        if (!url) return '';
        let videoId = '';
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = url.match(regExp);
        if (match && match[2].length === 11) {
            videoId = match[2];
        } else {
            return url;
        }
        return `https://www.youtube.com/embed/${videoId}?autoplay=1`;
    }
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>
