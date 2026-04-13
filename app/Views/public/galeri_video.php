<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="max-w-7xl mx-auto px-6 md:px-12 pt-32 pb-24" x-data="{ 
    modalOpen: false, 
    videoSrc: '', 
    videoTitle: '', 
    videoType: '',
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
    }
}">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 mb-8 text-sm text-on-surface-variant font-heading">
        <a class="hover:text-primary-700 transition-colors" href="<?= base_url('/') ?>">Beranda</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-gold-500">Galeri Video</span>
    </nav>

    <!-- Page Header -->
    <header class="mb-16 max-w-4xl">
        <h1 class="text-5xl font-extrabold text-primary-900 tracking-tight mb-4 font-heading">Galeri Video</h1>
        <p class="text-on-surface-variant text-lg leading-relaxed max-w-2xl font-body">Menelusuri warisan intelektual melalui rekaman visual khutbah, seminar internasional, dan dokumentasi sejarah.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <?php if (!empty($videos)): ?>
            <?php foreach ($videos as $vid): ?>
            <article class="group" @click="openVideo(<?= htmlspecialchars(json_encode($vid)) ?>)">
                <div class="relative aspect-video rounded-xl overflow-hidden bg-primary-50 shadow-sm cursor-pointer">
                    <?php if (!empty($vid['thumbnail'])): ?>
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?= base_url($vid['thumbnail']) ?>" alt="<?= esc($vid['title']) ?>"/>
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-primary-900 to-primary-700 flex items-center justify-center">
                            <span class="material-symbols-outlined text-6xl text-white/30">videocam</span>
                        </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-primary-900/20 group-hover:bg-primary-900/40 transition-colors flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <span class="material-symbols-outlined text-white text-4xl" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                        </div>
                    </div>
                    <?php if (!empty($vid['duration'])): ?>
                        <div class="absolute bottom-4 right-4 px-2 py-1 bg-black/60 backdrop-blur-md rounded text-[10px] text-white font-bold tracking-tighter"><?= esc($vid['duration']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mt-6 font-heading">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gold-500"><?= date('d M Y', strtotime($vid['created_at'])) ?></span>
                    </div>
                    <h3 class="text-xl font-bold leading-tight text-primary-900 group-hover:text-gold-500 transition-colors"><?= esc($vid['title']) ?></h3>
                </div>
            </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-3 text-center py-20 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl text-primary-500/20 mb-4 block">videocam_off</span>
                <p class="text-lg">Belum ada video yang diupload.</p>
            </div>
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
</main>

<?= $this->section('scripts') ?>
<script>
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
