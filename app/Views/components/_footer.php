<!-- Footer -->
<footer class="bg-emerald-900 dark:bg-emerald-950 w-full py-16 px-12 mt-20 text-emerald-50">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 max-w-7xl mx-auto">
        <div class="flex flex-col gap-4">
            <div class="flex items-center gap-4 mb-2">
                <img src="<?= base_url('assets/img/logo_masjid.jpeg') ?>" alt="Logo Masjid Nailul Maram" class="w-12 h-12 object-contain rounded-lg shadow-lg shadow-emerald-950/20">
                <span class="text-white font-bold tracking-widest text-xl font-heading">Perpustakaan</span>
            </div>
            <p class="text-emerald-200/60 text-sm font-body leading-relaxed max-w-xs">Pusat ilmu pengetahuan dan arsip digital terpadu untuk kemaslahatan umat di lingkungan Masjid Jami Nailul Maram.</p>
<!--             <div class="flex gap-4 mt-4">
                <a class="w-10 h-10 rounded-full bg-emerald-800 flex items-center justify-center text-white hover:bg-emerald-700 transition-colors" href="#"><span class="material-symbols-outlined">facebook</span></a>
                <a class="w-10 h-10 rounded-full bg-emerald-800 flex items-center justify-center text-white hover:bg-emerald-700 transition-colors" href="#"><span class="material-symbols-outlined">share</span></a>
                <a class="w-10 h-10 rounded-full bg-emerald-800 flex items-center justify-center text-white hover:bg-emerald-700 transition-colors" href="#"><span class="material-symbols-outlined">mail</span></a>
            </div> -->
        </div>
        <div class="flex flex-col gap-4">
            <h4 class="text-white font-bold font-heading mb-6">Navigasi</h4>
            <ul class="flex flex-col gap-3">
                <li><a class="text-emerald-200/60 hover:text-amber-200 hover:underline transition-all underline-offset-4" href="<?= base_url('/') ?>">Beranda</a></li>
                <li><a class="text-emerald-200/60 hover:text-amber-200 hover:underline transition-all underline-offset-4" href="<?= base_url('tulisan') ?>">Tulisan</a></li>
                <li><a class="text-emerald-200/60 hover:text-amber-200 hover:underline transition-all underline-offset-4" href="<?= base_url('katalog-buku') ?>">Katalog</a></li>
                <li><a class="text-emerald-200/60 hover:text-amber-200 hover:underline transition-all underline-offset-4" href="<?= base_url('arsip/gambar') ?>">Arsip</a></li>
            </ul>
        </div>
        <div class="flex flex-col gap-6">
            <h4 class="text-white font-bold font-heading">Lokasi Masjid</h4>
            <div class="rounded-lg overflow-hidden border border-emerald-800/50 shadow-inner">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3973.935523907869!2d120.26522747365276!3d-5.114094294862933!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbc25e96830e7ed%3A0x96576e91d5c2cdad!2sMasjid%20Jami&#39;%20Nailul%20Maram%20Lappa!5e0!3m2!1sid!2sid!4v1772287149032!5m2!1sid!2sid" width="100%" height="150" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto pt-12 mt-12 border-t border-emerald-800/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-emerald-200/40 text-xs font-body">© 2025 Perpustakaan Masjid Jami Nailul Maram</p>
        <!-- <div class="flex gap-8 text-xs text-emerald-200/40 font-body">
            <a class="hover:text-amber-200" href="#">Kebijakan Privasi</a>
            <a class="hover:text-amber-200" href="#">Syarat & Ketentuan</a>
        </div> -->
    </div>
</footer>
