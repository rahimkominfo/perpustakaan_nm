<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex justify-between items-end mb-12">
    <div class="space-y-2">
        <div class="flex items-center space-x-2 text-gold-500 font-bold text-sm tracking-widest uppercase font-heading">
            <span class="h-px w-8 bg-gold-500"></span>
            <span>User Management</span>
        </div>
        <h2 class="text-4xl font-extrabold text-primary-900 tracking-tight leading-none font-heading"><?= esc($title) ?></h2>
        <p class="text-on-surface-variant max-w-lg leading-relaxed font-body">Silakan lengkapi data pengguna di bawah ini.</p>
    </div>
    <a href="<?= base_url('admin/users') ?>" class="bg-white border border-outline-variant/30 text-primary-900 px-6 py-3 rounded-xl font-bold flex items-center space-x-2 hover:bg-primary-50 transition-colors">
        <span class="material-symbols-outlined">arrow_back</span>
        <span>Kembali</span>
    </a>
</div>

<div class="bg-white rounded-3xl border border-outline-variant/10 shadow-sm p-8 max-w-2xl">
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-100 text-sm">
            <ul class="list-disc pl-5">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/users/store') ?>" method="post" class="space-y-6">
        <?= csrf_field() ?>
        
        <div>
            <label class="block text-sm font-bold text-primary-900 mb-2">Nama Lengkap *</label>
            <input type="text" name="full_name" value="<?= old('full_name') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Username *</label>
                <input type="text" name="username" value="<?= old('username') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Email *</label>
                <input type="email" name="email" value="<?= old('email') ?>" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Password *</label>
                <input type="password" name="password" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-primary-900 mb-2">Peran / Role *</label>
                <select name="role" class="w-full bg-primary-50/50 border border-outline-variant/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold-500 focus:border-transparent outline-none transition-all" required>
                    <option value="member" <?= old('role') === 'member' ? 'selected' : '' ?>>Member / Kontributor</option>
                    <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Administrator</option>
                </select>
            </div>
        </div>

        <div class="pt-6 border-t border-outline-variant/10 flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-10 py-3 rounded-xl font-bold flex items-center space-x-2 shadow-xl shadow-primary-900/20 hover:scale-[1.02] transition-transform">
                <span class="material-symbols-outlined">save</span>
                <span>Simpan Pengguna</span>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
