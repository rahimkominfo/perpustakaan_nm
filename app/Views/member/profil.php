<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto space-y-12">
    <!-- Profile Header Card -->
    <section class="relative">
        <div class="h-64 rounded-xl overflow-hidden relative">
            <img alt="Background" class="w-full h-full object-cover opacity-90" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCjq-5bowj8Hs9U9c5Ouda2YYWZbc-40xuoy2t_yiEYBV8K3D5eW2QHkJlwfZoRw4N1Fk3wyvK2NDSCnAPiurO8ajlbZxEzKY0UxkqchWHdXpVLfretkejXrqZQltIeyHYSmLjMZpUircAJ7MNCqK6ZEa1WxUbZTo38oJKfAFbkAN2Z2SlQksvTZ6t3VicorOn8bTYwO_mlJDdrzoB2fvDiFaG9k45AXIYcMmFu5pVhGEjWnfF2Z95Fjtv38qY_XfEo-8X5-HJzDTrE"/>
            <div class="absolute inset-0 bg-gradient-to-t from-primary-900/80 to-transparent"></div>
        </div>
        <div class="flex flex-col md:flex-row items-end gap-8 px-10 -mt-16 relative z-10">
            <div class="w-40 h-40 rounded-xl bg-white p-2 shadow-xl border border-outline-variant/10">
                <img alt="Profile Avatar" class="w-full h-full object-cover rounded-lg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiSZIO1mFdTne_MNavNmX7L1HwjMszDIkcxikLGdf1aU5BY5VO_6Z0lrBszJb75sNFocp77J_aqIkSiZ7HyMuGye8F1Eud8H5ytnS-I5_aieLJWsd9j5gZ2soVhR8rmWbFmhGkusRJr-UqC2P0p2kh3EK6WFFJ8IPB15xb_HVN7Z_wTx3hZxw32YHdJ3IOC6mQGEL5r2IaFJN154fU-3EITwH7VkM10XE-6rwKPrdjX0o2F-qgIkZXDEqdEC6woOqL2wfaC_Y7tdFe"/>
            </div>
            <div class="mb-4 space-y-1 flex-1">
                <div class="flex items-center gap-3">
                    <h1 class="text-4xl font-extrabold text-white tracking-tight font-heading">Ahmad Faisal</h1>
                    <span class="bg-gold-500 px-3 py-1 rounded-full text-[10px] font-bold text-white uppercase tracking-widest">Premium Member</span>
                </div>
                <p class="text-white/80 font-body text-lg">Pustakawan Senior & Kontributor Utama</p>
            </div>
            <button class="mb-4 bg-gold-500 text-white px-8 py-3 rounded-md font-bold text-sm tracking-wide shadow-lg hover:brightness-110 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">edit</span>
                Edit Profil
            </button>
        </div>
    </section>

    <!-- Bento Grid Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white p-10 rounded-xl border border-outline-variant/10 shadow-sm">
                <h3 class="text-2xl font-bold text-primary-900 mb-8 flex items-center gap-3 font-heading">
                    <span class="w-8 h-1 bg-gold-500 rounded-full"></span>
                    Informasi Pribadi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gold-500 uppercase tracking-widest font-heading">Nama Lengkap</label>
                        <p class="text-on-surface text-lg font-medium border-b border-outline-variant/30 pb-2">Ahmad Faisal Rahman</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gold-500 uppercase tracking-widest font-heading">Alamat Email</label>
                        <p class="text-on-surface text-lg font-medium border-b border-outline-variant/30 pb-2">ahmad.faisal@masjidjami.id</p>
                    </div>
                    <div class="md:col-span-2 space-y-1">
                        <label class="text-[10px] font-bold text-gold-500 uppercase tracking-widest font-heading">Biografi Singkat</label>
                        <p class="text-on-surface leading-relaxed pt-2">Berdedikasi untuk melestarikan manuskrip kuno Nusantara dan literatur Islam klasik. Aktif mengkurasi arsip digital Masjid Jami Nailul Maram sejak tahun 2018.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="space-y-8">
            <div class="bg-primary-900 p-8 rounded-xl text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <span class="material-symbols-outlined text-8xl">auto_stories</span>
                </div>
                <h3 class="text-lg font-bold mb-8 relative z-10 font-heading">Aktivitas Saya</h3>
                <div class="space-y-6 relative z-10">
                    <div>
                        <p class="text-white/60 text-xs uppercase tracking-widest mb-1">Total Tulisan</p>
                        <p class="text-4xl font-extrabold text-gold-500 font-heading">124</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
