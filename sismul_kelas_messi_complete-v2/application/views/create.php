<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-sky-200">
    <div class="messi-gradient p-6 text-white border-b-4 border-amber-400">
        <h2 class="text-2xl font-bold flex items-center">
            <i class="fas fa-cloud-upload-alt mr-3 text-amber-300"></i> Unggah Karya Multimedia Baru
        </h2>
        <p class="text-sky-100 text-sm mt-1">Lengkapi judul, deskripsi, thumbnail, video, dan audio karya Anda.</p>
    </div>

    <?php if(validation_errors() || $this->session->flashdata('error')): ?>
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 m-6 mb-0 rounded-lg text-sm">
            <?= validation_errors() ?>
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('welcome/create') ?>" method="post" enctype="multipart/form-data" class="p-6 space-y-5">
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Judul Karya</label>
            <input type="text" name="name" required placeholder="Contoh: Gol Tendangan Bebas Lionel Messi"
                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi Karya</label>
            <textarea name="description" rows="4" required placeholder="Tuliskan deskripsi detail karya multimedia..."
                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition"></textarea>
        </div>

        <div class="grid grid-cols-1 gap-4 bg-sky-50/70 p-4 rounded-xl border border-sky-100">
            <div>
                <label class="block text-sm font-bold text-sky-900 mb-1"><i class="fas fa-image mr-1 text-sky-600"></i> File Thumbnail (JPG/PNG)</label>
                <input type="file" name="thumbnail" accept="image/*" required
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-sky-600 file:text-white hover:file:bg-sky-700 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-sky-900 mb-1"><i class="fas fa-video mr-1 text-sky-600"></i> File Video (MP4/MKV)</label>
                <input type="file" name="filename" accept="video/*" required
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-sky-600 file:text-white hover:file:bg-sky-700 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-sky-900 mb-1"><i class="fas fa-music mr-1 text-amber-500"></i> File Audio (MP3/WAV)</label>
                <input type="file" name="audio" accept="audio/*" required
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-amber-400 file:text-slate-900 hover:file:bg-amber-500 transition">
            </div>
        </div>

        <div class="pt-4 flex justify-end space-x-3 border-t border-slate-100">
            <a href="<?= base_url() ?>" class="px-5 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold transition">
                Batal
            </a>
            <button type="submit" name="submit" class="px-6 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-900 font-extrabold shadow-lg transition flex items-center">
                <i class="fas fa-paper-plane mr-2"></i> Publikasikan Semua Karya
            </button>
        </div>
    </form>
</div>