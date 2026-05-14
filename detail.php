<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toyota Avanza 2020 G MT - Pajak Panjang | Amzor OLX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#002f34',
                        accent: '#3a77ff',
                        sell: '#fff0e6',
                        sellBorder: '#ffce32',
                        olxGreen: '#23e5db',
                        cardHover: '#f2f4f5',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .sell-btn { background: linear-gradient(135deg, #ffce32 0%, #ffa801 100%); }
        .sell-btn:hover { background: linear-gradient(135deg, #ffa801 0%, #ff8c00 100%); }
        .search-input:focus { outline: none; box-shadow: 0 0 0 2px #3a77ff; }
        .hero-gradient { background: linear-gradient(135deg, #002f34 0%, #004a52 50%, #006d6f 100%); }
        .mobile-menu { transform: translateX(-100%); transition: transform 0.3s cubic-bezier(0.4,0,0.2,1); }
        .mobile-menu.active { transform: translateX(0); }
        .overlay { opacity: 0; visibility: hidden; transition: all 0.3s ease; }
        .overlay.active { opacity: 1; visibility: visible; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .bottom-nav-item { position: relative; }
        .bottom-nav-item .nav-indicator { width: 4px; height: 4px; border-radius: 50%; background: #23e5db; position: absolute; top: -2px; left: 50%; transform: translateX(-50%); }
        .mobile-menu-link { transition: all 0.15s ease; }
        .mobile-menu-link:active { background: #f0fdfa; transform: scale(0.98); }
        .gallery-thumb { transition: all 0.15s ease; }
        .gallery-thumb.active { border-color: #002f34; opacity: 1; }
        .gallery-thumb:not(.active) { opacity: 0.6; }
        .gallery-thumb:hover { opacity: 1; }
        @media (max-width: 767px) {
            body { padding-bottom: 72px; }
        }
    </style>
</head>
<body class="bg-gray-50 text-primary">

    <!-- ===== TOP NAVBAR ===== -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <!-- Main nav row -->
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-14 md:h-16 gap-2 md:gap-4">

                <!-- Hamburger (mobile only) -->
                <button onclick="toggleMobileMenu()" class="md:hidden flex items-center justify-center w-9 h-9 rounded-lg hover:bg-gray-100 transition">
                    <i class="fa-solid fa-bars text-lg text-primary"></i>
                </button>

                <!-- Logo -->
                <a href="index.php" class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-9 h-9 md:w-10 md:h-10 rounded-lg bg-primary flex items-center justify-center">
                        <span class="text-white font-extrabold text-base md:text-lg">A</span>
                    </div>
                    <span class="text-lg md:text-xl font-extrabold text-primary hidden sm:block">Amzor<span class="text-accent">OLX</span></span>
                </a>

                <!-- Location selector (desktop) -->
                <div class="hidden lg:flex items-center gap-2 border border-gray-300 rounded-lg px-3 py-2 cursor-pointer hover:border-primary transition min-w-[180px]">
                    <i class="fa-solid fa-location-dot text-primary"></i>
                    <span class="text-sm font-medium truncate">Seluruh Indonesia</span>
                    <i class="fa-solid fa-chevron-down text-xs ml-auto"></i>
                </div>

                <!-- Search bar (desktop) -->
                <div class="hidden md:flex flex-1 max-w-xl">
                    <div class="flex w-full border-2 border-primary rounded-lg overflow-hidden">
                        <input type="text" placeholder="Cari mobil, HP, laptop, dan lainnya..."
                            class="search-input flex-1 px-4 py-2 text-sm bg-white">
                        <button class="bg-primary text-white px-4 hover:bg-opacity-90 transition">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </div>

                <!-- Right side actions -->
                <div class="flex items-center gap-2 md:gap-3">
                    <!-- Language (desktop) -->
                    <div class="hidden lg:flex items-center gap-1 text-sm font-medium cursor-pointer hover:text-accent transition">
                        <span>ID</span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>

                    <!-- Login -->
                    <a href="#" class="hidden sm:flex items-center gap-2 text-sm font-semibold text-primary hover:text-accent transition">
                        <i class="fa-regular fa-user text-lg"></i>
                        <span class="hidden lg:inline">Masuk</span>
                    </a>

                    <!-- Sell button -->
                    <button class="sell-btn text-primary font-bold px-4 py-2 md:px-5 rounded-full text-xs md:text-sm flex items-center gap-1.5 md:gap-2 shadow-md hover:shadow-lg transition-all">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>Jual</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile search row -->
        <div class="md:hidden border-t border-gray-100 px-3 py-2">
            <div class="flex items-center gap-2">
                <button class="flex-shrink-0 flex items-center gap-1 bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-2 text-xs font-medium text-primary">
                    <i class="fa-solid fa-location-dot text-accent text-[10px]"></i>
                    <span class="max-w-[60px] truncate">Jakarta</span>
                    <i class="fa-solid fa-chevron-down text-[8px] text-gray-400"></i>
                </button>
                <div class="flex flex-1 border-2 border-primary rounded-lg overflow-hidden">
                    <input type="text" placeholder="Cari di Amzor OLX..."
                        class="search-input flex-1 px-3 py-2 text-sm bg-white min-w-0">
                    <button class="bg-primary text-white px-3 hover:bg-opacity-90 transition">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- ===== MOBILE SLIDE MENU ===== -->
    <div id="overlay" class="overlay fixed inset-0 bg-black/50 z-[60]" onclick="toggleMobileMenu()"></div>
    <nav id="mobileMenu" class="mobile-menu fixed top-0 left-0 w-[280px] h-full bg-white z-[70] shadow-2xl overflow-y-auto">
        <!-- Menu header with gradient -->
        <div class="hero-gradient p-5 pb-6">
            <div class="flex items-center justify-between mb-5">
                <a href="index.php" class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center">
                        <span class="text-primary font-extrabold text-sm">A</span>
                    </div>
                    <span class="text-base font-extrabold text-white">Amzor<span class="text-olxGreen">OLX</span></span>
                </a>
                <button onclick="toggleMobileMenu()" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition">
                    <i class="fa-solid fa-xmark text-sm text-white"></i>
                </button>
            </div>
            <!-- User profile card -->
            <a href="#" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-white/20 border-2 border-white/30 flex items-center justify-center">
                    <i class="fa-regular fa-user text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-white">Masuk / Daftar</p>
                    <p class="text-xs text-white/60">Kelola akun kamu</p>
                </div>
                <i class="fa-solid fa-chevron-right text-xs text-white/40 ml-auto"></i>
            </a>
        </div>

        <!-- Quick actions -->
        <div class="px-4 py-3 border-b">
            <div class="grid grid-cols-3 gap-2">
                <a href="#" class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-blue-50 hover:bg-blue-100 transition">
                    <i class="fa-solid fa-tag text-blue-500"></i>
                    <span class="text-[10px] font-semibold text-blue-700">Iklan Saya</span>
                </a>
                <a href="#" class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-red-50 hover:bg-red-100 transition">
                    <i class="fa-regular fa-heart text-red-500"></i>
                    <span class="text-[10px] font-semibold text-red-700">Favorit</span>
                </a>
                <a href="#" class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-green-50 hover:bg-green-100 transition">
                    <i class="fa-regular fa-comment-dots text-green-500"></i>
                    <span class="text-[10px] font-semibold text-green-700">Chat</span>
                </a>
            </div>
        </div>

        <!-- Location (mobile) -->
        <div class="px-4 py-3 border-b">
            <button class="flex items-center gap-3 w-full text-left p-2.5 rounded-xl hover:bg-gray-50 transition mobile-menu-link">
                <div class="w-9 h-9 rounded-full bg-accent/10 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-location-dot text-accent text-sm"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider">Lokasi kamu</p>
                    <p class="text-sm font-semibold text-primary truncate">Seluruh Indonesia</p>
                </div>
                <i class="fa-solid fa-chevron-right text-xs text-gray-300 ml-auto"></i>
            </button>
        </div>

        <!-- Menu links -->
        <div class="px-4 py-3">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 px-2.5">Menu Utama</p>
            <ul class="space-y-0.5">
                <li><a href="index.php" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm font-medium text-primary"><div class="w-8 h-8 rounded-lg bg-primary/5 flex items-center justify-center"><i class="fa-solid fa-house text-primary text-xs"></i></div> Beranda</a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm font-medium text-primary"><div class="w-8 h-8 rounded-lg bg-primary/5 flex items-center justify-center"><i class="fa-solid fa-clock-rotate-left text-primary text-xs"></i></div> Baru Dilihat</a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm font-medium text-primary"><div class="w-8 h-8 rounded-lg bg-primary/5 flex items-center justify-center"><i class="fa-solid fa-bell text-primary text-xs"></i></div> Notifikasi <span class="ml-auto bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">3</span></a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm font-medium text-primary"><div class="w-8 h-8 rounded-lg bg-primary/5 flex items-center justify-center"><i class="fa-solid fa-shield-halved text-primary text-xs"></i></div> Keamanan</a></li>
            </ul>
        </div>

        <!-- Categories in menu -->
        <div class="px-4 py-3 border-t">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 px-2.5">Kategori</p>
            <ul class="space-y-0.5">
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-700"><div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center"><i class="fa-solid fa-car text-blue-500 text-xs"></i></div> Mobil</a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-700"><div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center"><i class="fa-solid fa-house text-green-500 text-xs"></i></div> Properti</a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-700"><div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center"><i class="fa-solid fa-mobile-screen text-purple-500 text-xs"></i></div> Handphone</a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-700"><div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center"><i class="fa-solid fa-motorcycle text-orange-500 text-xs"></i></div> Motor</a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-700"><div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center"><i class="fa-solid fa-laptop text-red-500 text-xs"></i></div> Elektronik</a></li>
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-700"><div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center"><i class="fa-solid fa-ellipsis text-gray-500 text-xs"></i></div> Lihat Semua</a></li>
            </ul>
        </div>

        <!-- Settings & Language -->
        <div class="px-4 py-3 border-t">
            <ul class="space-y-0.5">
                <li><button class="mobile-menu-link flex items-center gap-3 w-full text-left px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-600"><div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center"><i class="fa-solid fa-globe text-gray-500 text-xs"></i></div> Bahasa: Indonesia <i class="fa-solid fa-chevron-right text-[10px] text-gray-300 ml-auto"></i></button></li>
                <li><button class="mobile-menu-link flex items-center gap-3 w-full text-left px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm text-gray-600"><div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center"><i class="fa-solid fa-circle-question text-gray-500 text-xs"></i></div> Pusat Bantuan <i class="fa-solid fa-chevron-right text-[10px] text-gray-300 ml-auto"></i></button></li>
            </ul>
        </div>

        <!-- App download prompt -->
        <div class="px-4 py-4 border-t bg-gray-50">
            <div class="flex items-center gap-3 p-3 bg-white rounded-xl border border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center flex-shrink-0">
                    <span class="text-white font-extrabold text-sm">A</span>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-primary">Download App</p>
                    <p class="text-[10px] text-gray-400">Pengalaman lebih baik</p>
                </div>
                <a href="#" class="ml-auto bg-primary text-white text-[10px] font-bold px-3 py-1.5 rounded-lg hover:bg-opacity-90 transition">Install</a>
            </div>
        </div>
    </nav>

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
            document.body.classList.toggle('overflow-hidden');
        }
    </script>

    <!-- ===== BREADCRUMB ===== -->
    <nav class="max-w-7xl mx-auto px-3 md:px-4 py-3 hidden md:block">
        <ol class="flex items-center gap-2 text-xs text-gray-500">
            <li><a href="index.php" class="hover:text-accent transition">Beranda</a></li>
            <li><i class="fa-solid fa-chevron-right text-[8px]"></i></li>
            <li><a href="#" class="hover:text-accent transition">Mobil</a></li>
            <li><i class="fa-solid fa-chevron-right text-[8px]"></i></li>
            <li><a href="#" class="hover:text-accent transition">Toyota</a></li>
            <li><i class="fa-solid fa-chevron-right text-[8px]"></i></li>
            <li class="text-primary font-medium">Toyota Avanza 2020 G MT</li>
        </ol>
    </nav>

    <!-- ===== AD DETAIL CONTENT ===== -->
    <main class="max-w-7xl mx-auto px-0 md:px-4 pb-6 md:pb-10">
        <div class="flex flex-col lg:flex-row gap-0 md:gap-6">

            <!-- Left Column: Gallery & Details -->
            <div class="flex-1 min-w-0">

                <!-- Image Gallery -->
                <div class="bg-white md:rounded-xl overflow-hidden md:border border-gray-100">
                    <!-- Main Image -->
                    <div class="relative aspect-[4/3] md:aspect-[16/10] bg-gray-100">
                        <img id="mainImage" src="https://placehold.co/800x600" alt="Toyota Avanza 2020" class="w-full h-full object-cover">
                        <!-- Image counter (mobile) -->
                        <div class="absolute bottom-3 right-3 bg-black/60 text-white text-xs font-medium px-2.5 py-1 rounded-full md:hidden">
                            <i class="fa-regular fa-image mr-1"></i> 1 / 5
                        </div>
                        <!-- Nav arrows (desktop) -->
                        <button class="hidden md:flex absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full items-center justify-center shadow hover:bg-white transition">
                            <i class="fa-solid fa-chevron-left text-sm text-primary"></i>
                        </button>
                        <button class="hidden md:flex absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full items-center justify-center shadow hover:bg-white transition">
                            <i class="fa-solid fa-chevron-right text-sm text-primary"></i>
                        </button>
                        <!-- Back button (mobile) -->
                        <a href="index.php" class="md:hidden absolute top-3 left-3 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center shadow">
                            <i class="fa-solid fa-arrow-left text-sm text-primary"></i>
                        </a>
                        <!-- Share/Favorite (mobile) -->
                        <div class="md:hidden absolute top-3 right-3 flex gap-2">
                            <button class="w-9 h-9 bg-white/90 rounded-full flex items-center justify-center shadow">
                                <i class="fa-solid fa-share-nodes text-sm text-primary"></i>
                            </button>
                            <button class="w-9 h-9 bg-white/90 rounded-full flex items-center justify-center shadow">
                                <i class="fa-regular fa-heart text-sm text-primary"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Thumbnail strip -->
                    <div class="hidden md:flex gap-2 p-3 overflow-x-auto hide-scrollbar">
                        <button class="gallery-thumb active flex-shrink-0 w-16 h-16 rounded-lg border-2 border-primary overflow-hidden">
                            <img src="https://placehold.co/200x200" alt="Thumb 1" class="w-full h-full object-cover">
                        </button>
                        <button class="gallery-thumb flex-shrink-0 w-16 h-16 rounded-lg border-2 border-transparent overflow-hidden">
                            <img src="https://placehold.co/200x200" alt="Thumb 2" class="w-full h-full object-cover">
                        </button>
                        <button class="gallery-thumb flex-shrink-0 w-16 h-16 rounded-lg border-2 border-transparent overflow-hidden">
                            <img src="https://placehold.co/200x200" alt="Thumb 3" class="w-full h-full object-cover">
                        </button>
                        <button class="gallery-thumb flex-shrink-0 w-16 h-16 rounded-lg border-2 border-transparent overflow-hidden">
                            <img src="https://placehold.co/200x200" alt="Thumb 4" class="w-full h-full object-cover">
                        </button>
                        <button class="gallery-thumb flex-shrink-0 w-16 h-16 rounded-lg border-2 border-transparent overflow-hidden">
                            <img src="https://placehold.co/200x200" alt="Thumb 5" class="w-full h-full object-cover">
                        </button>
                    </div>
                </div>

                <!-- Price & Title Section -->
                <div class="bg-white md:rounded-xl md:border border-gray-100 p-4 md:p-6 mt-0 md:mt-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-2xl md:text-3xl font-extrabold text-primary">Rp 185.000.000</p>
                            <h1 class="text-base md:text-lg font-semibold text-gray-800 mt-2 leading-snug">Toyota Avanza 2020 G MT - Pajak Panjang, Tangan Pertama</h1>
                        </div>
                        <!-- Desktop actions -->
                        <div class="hidden md:flex items-center gap-2 flex-shrink-0">
                            <button class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center hover:border-red-300 hover:bg-red-50 transition">
                                <i class="fa-regular fa-heart text-gray-500 hover:text-red-500"></i>
                            </button>
                            <button class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center hover:border-accent hover:bg-blue-50 transition">
                                <i class="fa-solid fa-share-nodes text-gray-500"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Meta info -->
                    <div class="flex flex-wrap items-center gap-3 mt-4 text-xs text-gray-500">
                        <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot text-accent"></i> Jakarta Selatan</span>
                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                        <span class="flex items-center gap-1"><i class="fa-regular fa-clock"></i> Diposting hari ini</span>
                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                        <span class="flex items-center gap-1"><i class="fa-regular fa-eye"></i> 234 dilihat</span>
                    </div>
                </div>

                <!-- Detail Specifications -->
                <div class="bg-white md:rounded-xl md:border border-gray-100 p-4 md:p-6 mt-2 md:mt-4">
                    <h2 class="text-base md:text-lg font-bold text-primary mb-4">Detail</h2>
                    <div class="grid grid-cols-2 gap-y-3 gap-x-4 text-sm">
                        <div>
                            <p class="text-gray-400 text-xs">Merek</p>
                            <p class="font-medium text-primary">Toyota</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Model</p>
                            <p class="font-medium text-primary">Avanza</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Tahun</p>
                            <p class="font-medium text-primary">2020</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Kilometer</p>
                            <p class="font-medium text-primary">45.000 km</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Transmisi</p>
                            <p class="font-medium text-primary">Manual</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Bahan Bakar</p>
                            <p class="font-medium text-primary">Bensin</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Warna</p>
                            <p class="font-medium text-primary">Silver Metalik</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Tipe</p>
                            <p class="font-medium text-primary">G MT</p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white md:rounded-xl md:border border-gray-100 p-4 md:p-6 mt-2 md:mt-4">
                    <h2 class="text-base md:text-lg font-bold text-primary mb-3">Deskripsi</h2>
                    <div class="text-sm text-gray-700 leading-relaxed space-y-3">
                        <p>Dijual Toyota Avanza 2020 tipe G Manual Transmission. Mobil tangan pertama dari baru, pemakaian pribadi. Pajak panjang sampai bulan November 2026.</p>
                        <p><strong>Spesifikasi:</strong></p>
                        <ul class="list-disc list-inside space-y-1 text-gray-600">
                            <li>Kilometer 45.000 (service record resmi)</li>
                            <li>Interior original, bersih, tidak bau</li>
                            <li>Body mulus, tidak pernah nabrak</li>
                            <li>Mesin halus, kering, tidak rembes</li>
                            <li>Ban baru semua (2024)</li>
                            <li>AC dingin, double blower</li>
                        </ul>
                        <p><strong>Kelengkapan:</strong> STNK, BPKB, Faktur, Kunci serep, Buku manual, Buku service</p>
                        <p>Lokasi: Jakarta Selatan (bisa lihat unit langsung)</p>
                        <p class="text-xs text-gray-400">Harga nego tipis. Tidak melayani SMS, hubungi via chat atau telepon.</p>
                    </div>
                </div>

            </div>

            <!-- Right Column: Seller & Actions -->
            <div class="w-full lg:w-[360px] flex-shrink-0 mt-2 md:mt-0">

                <!-- Seller Card -->
                <div class="bg-white md:rounded-xl md:border border-gray-100 p-4 md:p-5 sticky top-20">
                    <!-- Seller info -->
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <img src="https://placehold.co/100x100" alt="Seller Avatar" class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-primary truncate">Ahmad Seller</p>
                            <p class="text-xs text-gray-400">Anggota sejak 2021</p>
                        </div>
                        <a href="#" class="ml-auto text-xs font-semibold text-accent hover:underline">Profil</a>
                    </div>

                    <!-- Seller stats -->
                    <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl mb-4 text-xs">
                        <div class="text-center flex-1">
                            <p class="font-bold text-primary">12</p>
                            <p class="text-gray-400">Iklan</p>
                        </div>
                        <div class="w-px h-8 bg-gray-200"></div>
                        <div class="text-center flex-1">
                            <p class="font-bold text-primary">4.8</p>
                            <p class="text-gray-400">Rating</p>
                        </div>
                        <div class="w-px h-8 bg-gray-200"></div>
                        <div class="text-center flex-1">
                            <p class="font-bold text-green-600">Online</p>
                            <p class="text-gray-400">Status</p>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="space-y-2.5">
                        <button class="w-full bg-accent text-white font-bold py-3 rounded-lg hover:bg-blue-600 transition text-sm flex items-center justify-center gap-2">
                            <i class="fa-regular fa-comment-dots"></i>
                            Chat dengan Penjual
                        </button>
                        <button class="w-full border-2 border-primary text-primary font-bold py-3 rounded-lg hover:bg-primary hover:text-white transition text-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-phone"></i>
                            Hubungi via Telepon
                        </button>
                    </div>

                    <!-- Safety tips -->
                    <div class="mt-4 p-3 bg-yellow-50 border border-yellow-100 rounded-xl">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-yellow-500 text-sm mt-0.5"></i>
                            <div>
                                <p class="text-xs font-bold text-yellow-800 mb-1">Tips Keamanan</p>
                                <ul class="text-[11px] text-yellow-700 space-y-0.5">
                                    <li>• Jangan transfer sebelum cek barang</li>
                                    <li>• Temui penjual di tempat ramai</li>
                                    <li>• Periksa kelengkapan dokumen</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Map Placeholder -->
                <div class="bg-white md:rounded-xl md:border border-gray-100 p-4 md:p-5 mt-2 md:mt-4">
                    <h3 class="text-sm font-bold text-primary mb-3">Lokasi Iklan</h3>
                    <div class="aspect-[16/9] bg-gray-100 rounded-xl flex items-center justify-center border border-gray-200">
                        <div class="text-center text-gray-400">
                            <i class="fa-solid fa-map-location-dot text-3xl mb-2"></i>
                            <p class="text-xs font-medium">Jakarta Selatan, DKI Jakarta</p>
                        </div>
                    </div>
                </div>

                <!-- Report -->
                <div class="bg-white md:rounded-xl md:border border-gray-100 p-4 mt-2 md:mt-4">
                    <button class="flex items-center gap-2 text-xs text-gray-400 hover:text-red-500 transition">
                        <i class="fa-regular fa-flag"></i>
                        <span>Laporkan iklan ini</span>
                    </button>
                </div>
            </div>

        </div>
    </main>

    <!-- ===== SIMILAR ADS ===== -->
    <section class="bg-white border-t">
        <div class="max-w-7xl mx-auto px-3 md:px-4 py-6 md:py-8">
            <h2 class="text-base md:text-lg font-bold text-primary mb-4">Iklan Serupa</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2.5 md:gap-4">

                <!-- Similar Ad 1 -->
                <div class="ad-card bg-white rounded-xl border border-gray-100 overflow-hidden transition cursor-pointer group">
                    <div class="relative">
                        <div class="aspect-[4/3] bg-gray-200">
                            <img src="https://placehold.co/600x400" alt="Ad Image" class="w-full h-full object-cover">
                        </div>
                        <button class="heart-btn absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow">
                            <i class="fa-regular fa-heart text-gray-500 text-sm"></i>
                        </button>
                    </div>
                    <div class="p-2.5 md:p-3">
                        <p class="text-base md:text-lg font-bold text-primary">Rp 175.000.000</p>
                        <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Toyota Avanza 2019 E MT - Terawat</h3>
                        <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                            <span><i class="fa-solid fa-location-dot mr-1"></i>Depok</span>
                            <span>2 hari lalu</span>
                        </div>
                    </div>
                </div>

                <!-- Similar Ad 2 -->
                <div class="ad-card bg-white rounded-xl border border-gray-100 overflow-hidden transition cursor-pointer group">
                    <div class="relative">
                        <div class="aspect-[4/3] bg-gray-200">
                            <img src="https://placehold.co/600x400" alt="Ad Image" class="w-full h-full object-cover">
                        </div>
                        <button class="heart-btn absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow">
                            <i class="fa-regular fa-heart text-gray-500 text-sm"></i>
                        </button>
                    </div>
                    <div class="p-2.5 md:p-3">
                        <p class="text-base md:text-lg font-bold text-primary">Rp 195.000.000</p>
                        <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Toyota Avanza Veloz 2020 AT - Low KM</h3>
                        <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                            <span><i class="fa-solid fa-location-dot mr-1"></i>Tangerang</span>
                            <span>3 hari lalu</span>
                        </div>
                    </div>
                </div>

                <!-- Similar Ad 3 -->
                <div class="ad-card bg-white rounded-xl border border-gray-100 overflow-hidden transition cursor-pointer group">
                    <div class="relative">
                        <div class="aspect-[4/3] bg-gray-200">
                            <img src="https://placehold.co/600x400" alt="Ad Image" class="w-full h-full object-cover">
                        </div>
                        <button class="heart-btn absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow">
                            <i class="fa-regular fa-heart text-gray-500 text-sm"></i>
                        </button>
                    </div>
                    <div class="p-2.5 md:p-3">
                        <p class="text-base md:text-lg font-bold text-primary">Rp 160.000.000</p>
                        <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Daihatsu Xenia R 2020 - Pajak Baru</h3>
                        <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                            <span><i class="fa-solid fa-location-dot mr-1"></i>Bogor</span>
                            <span>5 hari lalu</span>
                        </div>
                    </div>
                </div>

                <!-- Similar Ad 4 -->
                <div class="ad-card bg-white rounded-xl border border-gray-100 overflow-hidden transition cursor-pointer group">
                    <div class="relative">
                        <div class="aspect-[4/3] bg-gray-200">
                            <img src="https://placehold.co/600x400" alt="Ad Image" class="w-full h-full object-cover">
                        </div>
                        <button class="heart-btn absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow">
                            <i class="fa-regular fa-heart text-gray-500 text-sm"></i>
                        </button>
                    </div>
                    <div class="p-2.5 md:p-3">
                        <p class="text-base md:text-lg font-bold text-primary">Rp 210.000.000</p>
                        <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Mitsubishi Xpander GLS 2021 AT - Like New</h3>
                        <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                            <span><i class="fa-solid fa-location-dot mr-1"></i>Bekasi</span>
                            <span>1 minggu lalu</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Col 1 -->
                <div>
                    <h4 class="font-bold text-sm mb-4 text-olxGreen">TENTANG AMZOR OLX</h4>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition">Karir</a></li>
                        <li><a href="#" class="hover:text-white transition">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                    </ul>
                </div>
                <!-- Col 2 -->
                <div>
                    <h4 class="font-bold text-sm mb-4 text-olxGreen">KATEGORI POPULER</h4>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-white transition">Mobil Bekas</a></li>
                        <li><a href="#" class="hover:text-white transition">Motor Bekas</a></li>
                        <li><a href="#" class="hover:text-white transition">Rumah Dijual</a></li>
                        <li><a href="#" class="hover:text-white transition">Handphone</a></li>
                        <li><a href="#" class="hover:text-white transition">Laptop & Komputer</a></li>
                    </ul>
                </div>
                <!-- Col 3 -->
                <div>
                    <h4 class="font-bold text-sm mb-4 text-olxGreen">BANTUAN</h4>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-white transition">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-white transition">Keamanan</a></li>
                        <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <!-- Col 4 -->
                <div>
                    <h4 class="font-bold text-sm mb-4 text-olxGreen">IKUTI KAMI</h4>
                    <div class="flex gap-3 mb-6">
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-olxGreen hover:text-primary transition">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-olxGreen hover:text-primary transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-olxGreen hover:text-primary transition">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-olxGreen hover:text-primary transition">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    </div>
                    <h4 class="font-bold text-sm mb-3 text-olxGreen">DOWNLOAD APP</h4>
                    <div class="flex flex-col gap-2">
                        <a href="#" class="flex items-center gap-2 bg-white/10 rounded-lg px-3 py-2 hover:bg-white/20 transition">
                            <i class="fa-brands fa-google-play text-lg"></i>
                            <span class="text-xs">Google Play</span>
                        </a>
                        <a href="#" class="flex items-center gap-2 bg-white/10 rounded-lg px-3 py-2 hover:bg-white/20 transition">
                            <i class="fa-brands fa-apple text-lg"></i>
                            <span class="text-xs">App Store</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="border-t border-white/10 mt-10 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center">
                        <span class="text-primary font-extrabold text-sm">A</span>
                    </div>
                    <span class="font-bold text-sm">Amzor<span class="text-olxGreen">OLX</span></span>
                </div>
                <p class="text-xs text-gray-400">&copy; 2026 Amzor OLX. Hak cipta dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>

    <!-- ===== MOBILE BOTTOM ACTION BAR ===== -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t md:hidden z-50 px-3 py-2.5" style="padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 10px);">
        <div class="flex items-center gap-2.5">
            <button class="w-11 h-11 rounded-full border border-gray-200 flex items-center justify-center hover:bg-red-50 hover:border-red-200 transition flex-shrink-0">
                <i class="fa-regular fa-heart text-gray-500"></i>
            </button>
            <button class="flex-1 bg-accent text-white font-bold py-3 rounded-lg text-sm flex items-center justify-center gap-2 hover:bg-blue-600 transition">
                <i class="fa-regular fa-comment-dots"></i>
                Chat
            </button>
            <button class="flex-1 border-2 border-primary text-primary font-bold py-3 rounded-lg text-sm flex items-center justify-center gap-2 hover:bg-primary hover:text-white transition">
                <i class="fa-solid fa-phone"></i>
                Telepon
            </button>
        </div>
    </div>

</body>
</html>
