<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-sky-200">
    <!-- Header Detail -->
    <div class="bg-slate-900 text-white p-6 border-b-4 border-amber-400 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <a href="<?= base_url() ?>" class="text-sky-400 hover:text-amber-300 text-xs font-bold uppercase tracking-wider inline-flex items-center mb-2">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
            <h1 class="text-2xl md:text-3xl font-extrabold"><?= htmlspecialchars($post->name) ?></h1>
        </div>

        <?php if($this->session->userdata('logged_in') || $this->session->userdata('admin')): ?>
            <div class="flex space-x-2">
                <a href="<?= site_url('welcome/update/'.$post->id) ?>" class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow transition flex items-center">
                    <i class="fas fa-edit mr-1.5"></i> Update
                </a>
                <a href="<?= site_url('welcome/delete/'.$post->id) ?>" onclick="return confirm('Yakin ingin menghapus karya multimedia ini?')" class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow transition flex items-center">
                    <i class="fas fa-trash-alt mr-1.5"></i> Delete
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="p-6 space-y-6">
        <!-- Video Player -->
        <?php if(!empty($post->filename)): ?>
            <div class="rounded-2xl overflow-hidden bg-black shadow-lg border-2 border-slate-800">
                <video controls class="w-full max-h-[480px]" poster="<?= !empty($post->thumbnail) ? base_url('upload/thumbnail/'.$post->thumbnail) : '' ?>">
                    <source src="<?= base_url('upload/video/'.$post->filename) ?>">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            </div>
        <?php endif; ?>

        <!-- Audio Player dengan Autoplay -->
        <?php if(!empty($post->audio)): ?>
            <div class="bg-sky-50 border border-sky-200 rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-amber-400 text-slate-900 flex items-center justify-center font-bold shadow">
                        <i class="fas fa-volume-up"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-sky-700 uppercase block">Audio Track (Autoplay)</span>
                        <span class="text-sm font-semibold text-slate-700"><?= htmlspecialchars($post->audio) ?></span>
                    </div>
                </div>
                <audio controls autoplay class="w-full sm:w-72">
                    <source src="<?= base_url('upload/audio/'.$post->audio) ?>">
                    Browser Anda tidak mendukung pemutar audio.
                </audio>
            </div>
        <?php endif; ?>

        <!-- Deskripsi Karya -->
        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">
            <h3 class="text-sm font-bold text-sky-800 uppercase tracking-wider mb-2">Deskripsi Karya</h3>
            <p class="text-slate-700 leading-relaxed whitespace-pre-line"><?= htmlspecialchars($post->description) ?></p>
        </div>
    </div>
</div>