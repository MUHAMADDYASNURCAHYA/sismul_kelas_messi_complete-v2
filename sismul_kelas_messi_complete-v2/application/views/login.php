<div class="max-w-md mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden border border-sky-200 my-6">
    <div class="bg-slate-900 p-8 text-center text-white border-b-4 border-amber-400 relative overflow-hidden">
        <div class="w-16 h-16 bg-sky-500 text-white font-black text-2xl rounded-full flex items-center justify-center mx-auto mb-3 border-4 border-amber-400 shadow-lg">
            10
        </div>
        <h2 class="text-2xl font-extrabold tracking-wide">Panel Admin SISMUL</h2>
        <p class="text-sky-300 text-xs mt-1 uppercase tracking-widest">Autentikasi Pengelola Karya</p>
    </div>

    <?php if($this->session->flashdata('error')): ?>
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-3 m-6 mb-0 rounded text-sm">
            <i class="fas fa-exclamation-circle mr-1"></i> <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('welcome/proses_login') ?>" method="post" class="p-6 space-y-5">
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Username</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" name="username" required placeholder="Masukkan username admin"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition">
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Password</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition">
            </div>
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold shadow-lg shadow-sky-200 transition flex items-center justify-center">
            <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Panel
        </button>

        <div class="text-center pt-2">
            <a href="<?= base_url() ?>" class="text-sm text-slate-500 hover:text-sky-600 font-medium transition">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Beranda
            </a>
        </div>
    </form>
</div>