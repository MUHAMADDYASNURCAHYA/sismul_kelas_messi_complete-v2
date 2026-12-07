<!-- Banner Header -->
<div class="bg-slate-900 text-white p-8 rounded-2xl shadow-xl mb-8 flex flex-col md:flex-row justify-between items-center border-b-4 border-sky-400 relative overflow-hidden">
    <div class="z-10">
        <span class="bg-amber-400 text-slate-900 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">GOAT Multimedia Edition</span>
        <h1 class="text-2xl md:text-4xl font-extrabold mt-2">Galeri Karya Video & Audio</h1>
        <p class="text-slate-300 text-sm mt-1">Koleksi karya multimedia dengan presisi layaknya sang maestro Lionel Messi.</p>
    </div>
    <div class="mt-4 md:mt-0 z-10 text-right hidden md:block">
        <div class="text-5xl font-black text-sky-400 opacity-80">MESSI 10</div>
        <div class="text-xs text-amber-400 tracking-widest mt-1">★★★ CAMPEONES DEL MUNDO</div>
    </div>
    <div class="absolute -right-6 -bottom-10 text-9xl font-black text-white/5 select-none pointer-events-none">10</div>
</div>

<!-- Flash Message -->
<?php if($this->session->flashdata('success')): ?>
    <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl mb-6 shadow">
        <i class="fas fa-check-circle mr-2"></i> <?= $this->session->flashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Grid Karya Multimedia -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if(!empty($home_post)): ?>
        <?php foreach($home_post as $data): ?>
            <div class="bg-white/95 rounded-2xl shadow-lg overflow-hidden border border-sky-200 hover:shadow-2xl hover:-translate-y-1 transition flex flex-col">
                <!-- Thumbnail -->
                <div class="relative h-48 bg-slate-900 overflow-hidden group">
                    <?php if(!empty($data['thumbnail'])): ?>
                        <img src="<?= base_url('upload/thumbnail/'.$data['thumbnail']) ?>" alt="<?= htmlspecialchars($data['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-sky-500 to-slate-900 text-white">
                            <i class="fas fa-film text-5xl opacity-50"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="absolute top-3 right-3 flex space-x-1">
                        <?php if(!empty($data['filename'])): ?>
                            <span class="bg-sky-600/90 text-white text-xs px-2.5 py-1 rounded-full font-semibold backdrop-blur-sm"><i class="fas fa-video mr-1"></i>Video</span>
                        <?php endif; ?>
                        <?php if(!empty($data['audio'])): ?>
                            <span class="bg-amber-400/95 text-slate-900 text-xs px-2.5 py-1 rounded-full font-bold backdrop-blur-sm"><i class="fas fa-music mr-1"></i>Audio</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Konten Kartu -->
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-lg text-slate-800 line-clamp-1"><?= htmlspecialchars($data['name']) ?></h3>
                        <p class="text-slate-600 text-sm mt-2 line-clamp-2"><?= htmlspecialchars($data['description']) ?></p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center">
                        <a href="<?= site_url('welcome/post/'.$data['id']) ?>" class="w-full text-center bg-sky-600 hover:bg-sky-700 text-white font-bold py-2 px-4 rounded-xl shadow transition text-sm">
                            <i class="fas fa-play-circle mr-1"></i> Putar Karya
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full bg-white rounded-2xl p-12 text-center border border-sky-200 shadow">
            <i class="fas fa-futbol text-5xl text-sky-300 mb-3 block"></i>
            <h3 class="text-lg font-bold text-slate-700">Belum Ada Karya Multimedia</h3>
            <p class="text-slate-500 text-sm mt-1">Silakan login sebagai admin untuk mengunggah karya video & audio baru.</p>
        </div>
    <?php endif; ?>
</div>