<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div x-data="{ 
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
    <div class="flex justify-between items-end mb-12">
        <div class="space-y-2">
            <div class="flex items-center space-x-2 text-gold-500 font-bold text-sm tracking-widest uppercase font-heading">
                <span class="h-px w-8 bg-gold-500"></span>
                <span>Manajemen Arsip</span>
            </div>
            <h2 class="text-4xl font-extrabold text-primary-900 tracking-tight leading-none font-heading"><?= esc($title) ?></h2>
            <p class="text-on-surface-variant max-w-lg leading-relaxed font-body">Kelola arsip video rekaman kajian, dokumentasi, dll.</p>
        </div>
        <button onclick="document.getElementById('uploadModal').classList.remove('hidden')" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-8 py-4 rounded-xl font-bold flex items-center space-x-3 shadow-xl shadow-primary-900/20 hover:scale-105 transition-transform font-heading">
            <span class="material-symbols-outlined">video_call</span>
            <span>Tambah Video</span>
        </button>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl mb-6 border border-emerald-100 font-semibold text-center">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php if (!empty($videos)): ?>
            <?php foreach ($videos as $vid): ?>
            <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden shadow-sm group">
                <div class="aspect-video bg-primary-100 relative">
                    <?php if ($vid['thumbnail']): ?>
                        <img src="<?= base_url($vid['thumbnail']) ?>" alt="<?= esc($vid['title']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-primary-300">
                            <span class="material-symbols-outlined text-6xl">play_circle</span>
                        </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-3">
                        <button @click="openVideo(<?= htmlspecialchars(json_encode($vid)) ?>)" class="bg-white text-primary-900 px-4 py-2 rounded-lg font-bold hover:bg-gold-500 hover:text-white transition-colors shadow-md flex items-center gap-2">
                            <span class="material-symbols-outlined">play_circle</span> Putar Video
                        </button>
                        <form action="<?= base_url('admin/arsip/video/delete/' . $vid['id']) ?>" method="post" onsubmit="return confirm('Hapus video ini?');">
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-red-600 transition-colors shadow-md flex items-center gap-2">
                                <span class="material-symbols-outlined">delete</span> Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-primary-900 mb-2 truncate font-heading"><?= esc($vid['title']) ?></h3>
                    <div class="flex items-center justify-between text-xs text-on-surface-variant font-semibold">
                        <span>Durasi: <?= esc($vid['duration'] ?? '-') ?></span>
                        <?php if ($vid['video_url']): ?>
                            <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded uppercase font-bold text-[10px]">YouTube URL</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full py-20 text-center text-on-surface-variant italic border-2 border-dashed border-outline-variant/20 rounded-2xl">
                Belum ada video yang diupload.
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
</div>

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

<!-- Upload Modal -->
<div id="uploadModal" class="fixed inset-0 z-50 bg-primary-900/50 backdrop-blur-sm hidden flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-lg w-full outline-none transform transition-transform border border-outline-variant/10">
        <div class="flex justify-between items-center mb-6 border-b border-outline-variant/10 pb-4">
            <h3 class="text-2xl font-bold font-heading text-primary-900">Tambah Video Baru</h3>
            <button onclick="document.getElementById('uploadModal').classList.add('hidden')" class="text-on-surface-variant hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined font-bold">close</span>
            </button>
        </div>
        <form action="<?= base_url('admin/arsip/video/store') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-1">Judul Video *</label>
                <input type="text" name="title" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-1">URL Video (opsional, misal YouTube URL)</label>
                <input type="text" name="video_url" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-1">Durasi</label>
                    <input type="text" name="duration" placeholder="00:00" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary-900 mb-1">Thumbnail Cover</label>
                    <input type="file" name="thumbnail" accept="image/*" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-3 py-1.5 file:mr-2 file:py-0.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-primary-100 file:text-primary-900">
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-1">Atau Upload File Video MP4 (Jika tidak pakai URL)</label>
                <input type="file" name="video_file" accept="video/mp4" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-3 py-1.5 file:mr-2 file:py-0.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-primary-100 file:text-primary-900">
            </div>
            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white font-bold px-8 py-2.5 rounded-xl shadow-lg hover:shadow-primary-900/30 hover:-translate-y-0.5 transition-all">Simpan Video</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
