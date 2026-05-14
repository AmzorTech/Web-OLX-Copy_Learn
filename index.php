<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amzor OLX - Jual Beli Online Mudah & Cepat</title>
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
        .category-card:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.12); transform: translateY(-2px); }
        .ad-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.12); }
        .sell-btn { background: linear-gradient(135deg, #ffce32 0%, #ffa801 100%); }
        .sell-btn:hover { background: linear-gradient(135deg, #ffa801 0%, #ff8c00 100%); }
        .search-input:focus { outline: none; box-shadow: 0 0 0 2px #3a77ff; }
        .hero-gradient { background: linear-gradient(135deg, #002f34 0%, #004a52 50%, #006d6f 100%); }
        .heart-btn:hover i { color: #e53e3e; }
        ::-webkit-scrollbar { height: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 3px; }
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
        @media (max-width: 767px) {
            body { padding-bottom: 72px; }
            .ad-card { border-radius: 0.5rem; }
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
                <li><a href="#" class="mobile-menu-link flex items-center gap-3 px-2.5 py-2.5 rounded-xl hover:bg-gray-50 text-sm font-medium text-primary"><div class="w-8 h-8 rounded-lg bg-primary/5 flex items-center justify-center"><i class="fa-solid fa-house text-primary text-xs"></i></div> Beranda</a></li>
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

    <!-- ===== HERO BANNER ===== -->
    <section class="hero-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 py-8 md:py-16">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 md:gap-8">
                <div class="max-w-lg text-center md:text-left">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold leading-tight mb-3 md:mb-4">
                        Jual Beli <span class="text-olxGreen">Lebih Mudah</span><br>di Amzor OLX
                    </h1>
                    <p class="text-gray-300 text-sm md:text-base mb-5 md:mb-6 max-w-sm mx-auto md:mx-0">Temukan barang bekas & baru dengan harga terbaik. Gratis pasang iklan, langsung laku!</p>
                    <div class="flex gap-3 justify-center md:justify-start">
                        <a href="#" class="bg-olxGreen text-primary font-bold px-5 py-2.5 md:px-6 md:py-3 rounded-lg hover:opacity-90 transition text-sm">
                            Mulai Jual
                        </a>
                        <a href="#ads" class="border border-white text-white font-bold px-5 py-2.5 md:px-6 md:py-3 rounded-lg hover:bg-white hover:text-primary transition text-sm">
                            Lihat Iklan
                        </a>
                    </div>
                    <!-- Mobile stats row -->
                    <div class="flex justify-center gap-6 mt-5 md:hidden">
                        <div class="text-center">
                            <p class="text-lg font-extrabold text-olxGreen">100K+</p>
                            <p class="text-[10px] text-gray-400">Iklan Aktif</p>
                        </div>
                        <div class="w-px bg-white/20"></div>
                        <div class="text-center">
                            <p class="text-lg font-extrabold text-olxGreen">50K+</p>
                            <p class="text-[10px] text-gray-400">Pengguna</p>
                        </div>
                        <div class="w-px bg-white/20"></div>
                        <div class="text-center">
                            <p class="text-lg font-extrabold text-olxGreen">9</p>
                            <p class="text-[10px] text-gray-400">Kategori</p>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="w-72 h-48 bg-white/10 backdrop-blur rounded-2xl flex items-center justify-center border border-white/20">
                        <div class="text-center">
                            <i class="fa-solid fa-handshake text-5xl text-olxGreen mb-3"></i>
                            <p class="text-sm text-gray-300">100.000+ Iklan Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CATEGORIES ===== -->
    <section class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-4 md:py-6">
            <h2 class="text-base md:text-lg font-bold mb-3 md:mb-4">Telusuri Kategori</h2>
            <div class="flex md:grid md:grid-cols-7 lg:grid-cols-9 gap-3 overflow-x-auto hide-scrollbar pb-2 md:pb-0 -mx-4 px-4 md:mx-0 md:px-0">

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-blue-50 flex items-center justify-center">
                        <i class="fa-solid fa-car text-lg md:text-xl text-blue-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Mobil</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-green-50 flex items-center justify-center">
                        <i class="fa-solid fa-house text-lg md:text-xl text-green-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Properti</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-purple-50 flex items-center justify-center">
                        <i class="fa-solid fa-mobile-screen text-lg md:text-xl text-purple-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Handphone</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-orange-50 flex items-center justify-center">
                        <i class="fa-solid fa-motorcycle text-lg md:text-xl text-orange-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Motor</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-red-50 flex items-center justify-center">
                        <i class="fa-solid fa-laptop text-lg md:text-xl text-red-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Elektronik</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-yellow-50 flex items-center justify-center">
                        <i class="fa-solid fa-briefcase text-lg md:text-xl text-yellow-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Lowongan</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-teal-50 flex items-center justify-center">
                        <i class="fa-solid fa-couch text-lg md:text-xl text-teal-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Perabotan</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-pink-50 flex items-center justify-center">
                        <i class="fa-solid fa-futbol text-lg md:text-xl text-pink-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Hobi</span>
                </a>

                <a href="#" class="category-card flex-shrink-0 w-[72px] md:w-auto flex flex-col items-center gap-1.5 md:gap-2 p-2.5 md:p-3 rounded-xl border border-gray-100 transition cursor-pointer">
                    <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-indigo-50 flex items-center justify-center">
                        <i class="fa-solid fa-ellipsis text-lg md:text-xl text-indigo-600"></i>
                    </div>
                    <span class="text-[11px] md:text-xs font-medium text-center">Lainnya</span>
                </a>

            </div>
        </div>
    </section>

    <!-- ===== ADS LISTING ===== -->
    <section id="ads" class="max-w-7xl mx-auto px-3 md:px-4 py-4 md:py-8">
        <div class="flex items-center justify-between mb-4 md:mb-6">
            <h2 class="text-base md:text-xl font-bold">Iklan Terbaru</h2>
            <div class="flex gap-1.5 md:gap-2 overflow-x-auto hide-scrollbar">
                <button class="px-2.5 md:px-3 py-1 md:py-1.5 text-[11px] md:text-xs font-semibold rounded-full bg-primary text-white whitespace-nowrap">Terbaru</button>
                <button class="px-2.5 md:px-3 py-1 md:py-1.5 text-[11px] md:text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition whitespace-nowrap">Termurah</button>
                <button class="px-2.5 md:px-3 py-1 md:py-1.5 text-[11px] md:text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition whitespace-nowrap">Termahal</button>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2.5 md:gap-4">

            <!-- Ad Card 1 -->
            <div class="ad-card bg-white rounded-xl border border-gray-100 overflow-hidden transition cursor-pointer group">
                <div class="relative">
                    <div class="aspect-[4/3] bg-gray-200">
                        <img src="https://placehold.co/600x400" alt="Ad Image" class="w-full h-full object-cover">
                    </div>
                    <span class="absolute top-2 left-2 bg-olxGreen text-primary text-[10px] font-bold px-2 py-0.5 rounded">FEATURED</span>
                    <button class="heart-btn absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow">
                        <i class="fa-regular fa-heart text-gray-500 text-sm"></i>
                    </button>
                </div>
                <div class="p-2.5 md:p-3">
                    <p class="text-base md:text-lg font-bold text-primary">Rp 185.000.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Toyota Avanza 2020 G MT - Pajak Panjang</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Jakarta Selatan</span>
                        <span>Hari ini</span>
                    </div>
                </div>
            </div>

            <!-- Ad Card 2 -->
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
                    <p class="text-base md:text-lg font-bold text-primary">Rp 4.500.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">iPhone 12 64GB - Fullset Mulus No Minus</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Bandung</span>
                        <span>2 jam lalu</span>
                    </div>
                </div>
            </div>

            <!-- Ad Card 3 -->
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
                    <p class="text-base md:text-lg font-bold text-primary">Rp 850.000.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Rumah 2 Lantai Siap Huni - Tangerang Selatan</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Tangerang</span>
                        <span>5 jam lalu</span>
                    </div>
                </div>
            </div>

            <!-- Ad Card 4 -->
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
                    <p class="text-base md:text-lg font-bold text-primary">Rp 15.500.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Honda Beat 2022 FI CBS - KM Rendah Istimewa</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Surabaya</span>
                        <span>Kemarin</span>
                    </div>
                </div>
            </div>

            <!-- Ad Card 5 -->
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
                    <p class="text-base md:text-lg font-bold text-primary">Rp 7.800.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">MacBook Air M1 2020 256GB - Like New</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Yogyakarta</span>
                        <span>Kemarin</span>
                    </div>
                </div>
            </div>

            <!-- Ad Card 6 -->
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
                    <p class="text-base md:text-lg font-bold text-primary">Rp 2.500.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Sofa Minimalis L Shape - Bahan Premium</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Bekasi</span>
                        <span>2 hari lalu</span>
                    </div>
                </div>
            </div>

            <!-- Ad Card 7 -->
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
                    <p class="text-base md:text-lg font-bold text-primary">Rp 1.200.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Sepeda Polygon Xtrada 5 2023 - Size M</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Malang</span>
                        <span>3 hari lalu</span>
                    </div>
                </div>
            </div>

            <!-- Ad Card 8 -->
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
                    <p class="text-base md:text-lg font-bold text-primary">Rp 3.200.000</p>
                    <h3 class="text-xs md:text-sm text-gray-700 mt-1 line-clamp-2 group-hover:text-accent transition">Samsung Galaxy A54 5G 128GB - Garansi SEIN</h3>
                    <div class="flex items-center justify-between mt-2 md:mt-3 text-[10px] md:text-[11px] text-gray-400">
                        <span><i class="fa-solid fa-location-dot mr-1"></i>Semarang</span>
                        <span>3 hari lalu</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Load more -->
        <div class="text-center mt-6 md:mt-8">
            <button class="w-full md:w-auto border-2 border-primary text-primary font-bold px-8 py-3 rounded-lg hover:bg-primary hover:text-white transition text-sm">
                Muat lebih banyak iklan
            </button>
        </div>
    </section>

    <!-- ===== PROMO BANNER ===== -->
    <section class="bg-white border-y">
        <div class="max-w-7xl mx-auto px-3 md:px-4 py-6 md:py-10">
            <div class="bg-gradient-to-r from-primary to-[#006d6f] rounded-xl md:rounded-2xl p-5 md:p-12 flex flex-col md:flex-row items-center justify-between gap-4 md:gap-6 text-center md:text-left">
                <div>
                    <h3 class="text-lg md:text-2xl font-extrabold text-white mb-1 md:mb-2">Punya barang menganggur?</h3>
                    <p class="text-gray-300 text-sm md:text-base">Jual sekarang di Amzor OLX. Gratis & mudah!</p>
                </div>
                <button class="sell-btn text-primary font-bold px-6 py-2.5 md:px-8 md:py-3 rounded-full text-sm flex items-center gap-2 shadow-lg whitespace-nowrap">
                    <i class="fa-solid fa-camera"></i>
                    Pasang Iklan Gratis
                </button>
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

    <!-- ===== MOBILE BOTTOM NAV ===== -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t md:hidden z-50" style="padding-bottom: env(safe-area-inset-bottom, 0px);">
        <div class="flex items-center justify-around py-1.5">
            <a href="#" class="bottom-nav-item flex flex-col items-center gap-0.5 text-primary px-3 py-1">
                <div class="nav-indicator"></div>
                <i class="fa-solid fa-house text-[17px]"></i>
                <span class="text-[10px] font-semibold">Beranda</span>
            </a>
            <a href="#" class="bottom-nav-item flex flex-col items-center gap-0.5 text-gray-400 px-3 py-1">
                <div class="relative">
                    <i class="fa-regular fa-heart text-[17px]"></i>
                    <span class="absolute -top-1 -right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                </div>
                <span class="text-[10px] font-medium">Favorit</span>
            </a>
            <a href="#" class="flex flex-col items-center -mt-6">
                <div class="w-13 h-13 sell-btn rounded-full flex items-center justify-center shadow-lg border-4 border-white" style="width:52px;height:52px;">
                    <i class="fa-solid fa-plus text-xl text-primary"></i>
                </div>
                <span class="text-[10px] font-bold text-primary mt-0.5">Jual</span>
            </a>
            <a href="#" class="bottom-nav-item flex flex-col items-center gap-0.5 text-gray-400 px-3 py-1">
                <div class="relative">
                    <i class="fa-regular fa-comment-dots text-[17px]"></i>
                    <span class="absolute -top-1 -right-1.5 bg-red-500 text-white text-[8px] font-bold w-3.5 h-3.5 rounded-full flex items-center justify-center">2</span>
                </div>
                <span class="text-[10px] font-medium">Chat</span>
            </a>
            <a href="#" class="bottom-nav-item flex flex-col items-center gap-0.5 text-gray-400 px-3 py-1">
                <i class="fa-regular fa-user text-[17px]"></i>
                <span class="text-[10px] font-medium">Akun</span>
            </a>
        </div>
    </nav>

</body>
</html>