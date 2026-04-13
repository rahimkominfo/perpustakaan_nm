<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="mb-8">
    <h1 class="text-3xl font-extrabold tracking-tight text-primary-900 font-heading">Moderasi Tulisan</h1>
    <p class="text-on-surface-variant font-body mt-1">Review and manage recent digital contributions.</p>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-12 gap-8 mb-12">
    <div class="col-span-8 bg-primary-900 rounded-2xl p-8 relative overflow-hidden flex flex-col justify-between min-h-[220px]">
        <div class="z-10">
            <h3 class="text-gold-100 text-sm font-bold tracking-widest uppercase mb-2 font-heading">Priority Task</h3>
            <h2 class="text-white text-3xl font-bold font-heading leading-tight max-w-md">Ada <?= count($tulisan ?? []) ?> tulisan yang menunggu tinjauan segera Anda.</h2>
        </div>
        <div class="z-10 flex items-center space-x-4">
            <a href="#pending-table" class="bg-gold-500 text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:scale-95 transition-transform font-heading">Mulai Meninjau</a>
        </div>
    </div>
</div>

<!-- Moderation Table -->
<div id="pending-table" class="bg-white rounded-2xl border border-outline-variant/10 shadow-sm overflow-hidden">
    <div class="px-8 py-6 border-b border-outline-variant/10 flex justify-between items-center bg-primary-50/30">
        <h3 class="font-heading font-bold text-lg text-primary-900">Antrian Moderasi</h3>
    </div>
    <table class="w-full text-left">
        <thead>
            <tr class="bg-primary-50/50">
                <th class="px-8 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant/70 font-heading">Judul</th>
                <th class="px-8 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant/70 font-heading">Penulis</th>
                <th class="px-8 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant/70 font-heading">Tipe</th>
                <th class="px-8 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant/70 font-heading">Tanggal</th>
                <th class="px-8 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant/70 font-heading text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/5">
            <?php if (!empty($tulisan)): ?>
                <?php foreach ($tulisan as $t): ?>
                <tr class="hover:bg-primary-50/10 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex flex-col">
                            <span class="font-bold text-primary-900 text-sm font-heading"><?= esc($t['title']) ?></span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium font-body text-on-surface"><?= esc($t['author_name'] ?? 'Anonim') ?></span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-2 py-1 bg-primary-100 text-primary-900 text-[10px] font-bold rounded uppercase tracking-tighter font-heading"><?= esc($t['content_type']) ?></span>
                    </td>
                    <td class="px-8 py-5 text-sm text-on-surface-variant font-body"><?= date('d M Y', strtotime($t['created_at'])) ?></td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="<?= base_url('tulisan/detail/' . $t['slug']) ?>" target="_blank" class="p-2 hover:bg-blue-50 rounded-lg text-blue-600 transition-colors" title="Lihat Detail">
                                <span class="material-symbols-outlined">visibility</span>
                            </a>
                            <form action="<?= base_url('admin/tulisan/approve/' . $t['id']) ?>" method="post" class="inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="p-2 hover:bg-emerald-50 rounded-lg text-emerald-700 transition-colors" title="Setujui">
                                    <span class="material-symbols-outlined">check_circle</span>
                                </button>
                            </form>
                            <button type="button" onclick="openRejectModal(<?= $t['id'] ?>)" class="p-2 hover:bg-red-50 rounded-lg text-red-600 transition-colors" title="Tolak">
                                <span class="material-symbols-outlined">cancel</span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center text-on-surface-variant italic">Tidak ada tulisan yang menunggu moderasi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 z-50 bg-primary-900/50 backdrop-blur-sm hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full">
        <h3 class="text-xl font-bold text-primary-900 mb-4 font-heading">Tolak Tulisan</h3>
        <form id="rejectForm" method="post">
            <?= csrf_field() ?>
            <div class="mb-4">
                <label class="block text-sm font-bold text-primary-900 mb-2">Alasan Penolakan</label>
                <textarea name="rejection_note" rows="3" class="w-full bg-primary-50 border border-outline-variant/20 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gold-500 outline-none" required></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="px-4 py-2 text-on-surface-variant font-bold">Batal</button>
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-xl font-bold shadow-lg hover:bg-red-700 transition-colors">Tolak Tulisan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(id) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        form.action = '<?= base_url('admin/tulisan/reject/') ?>/' + id;
        modal.classList.remove('hidden');
    }
</script>
<?= $this->endSection() ?>
