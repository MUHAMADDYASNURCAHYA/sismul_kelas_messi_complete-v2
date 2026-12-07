<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM10 Multimedia - Campeones del Mundo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #f8fafc 50%, #fef9c3 100%);
            min-height: 100vh;
        }
        .messi-gradient {
            background: linear-gradient(90deg, #38bdf8 0%, #0284c7 100%);
        }
    </style>
</head>
<body class="flex flex-col text-slate-800">

    <!-- Navbar Tema Argentina / Messi -->
    <nav class="messi-gradient text-white shadow-lg border-b-4 border-amber-400 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="<?= base_url() ?>" class="flex items-center space-x-3 group">
                <div class="bg-white text-sky-600 font-extrabold text-xl w-10 h-10 rounded-full flex items-center justify-center shadow-md border-2 border-amber-400 group-hover:scale-110 transition">
                    10
                </div>
                <div>
                    <span class="font-extrabold text-xl tracking-wider uppercase block leading-none">LM10 <span class="text-amber-300">SISMUL</span></span>
                    <span class="text-xs text-sky-100 tracking-widest">★★★ Multimedia Gallery</span>
                </div>
            </a>
            
            <div class="flex items-center space-x-4">
                <a href="<?= base_url() ?>" class="hover:text-amber-300 font-medium transition text-sm md:text-base">
                    <i class="fas fa-home mr-1"></i> Beranda
                </a>

                <?php if($this->session->userdata('logged_in') || $this->session->userdata('admin')): ?>
                    <a href="<?= site_url('welcome/create') ?>" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold py-2 px-4 rounded-full shadow transition text-sm flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Karya Baru
                    </a>
                    <a href="<?= site_url('welcome/logout') ?>" class="bg-rose-500 hover:bg-rose-600 text-white font-semibold py-2 px-4 rounded-full shadow transition text-sm flex items-center">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="<?= site_url('welcome/login') ?>" class="bg-slate-900 hover:bg-slate-800 text-amber-400 border border-amber-400 font-bold py-2 px-4 rounded-full shadow transition text-sm flex items-center">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login Admin
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-6xl w-full mx-auto px-4 py-8">