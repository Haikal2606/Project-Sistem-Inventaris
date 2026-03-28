<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventarisKu - Peminjaman Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Smooth transition untuk menu mobile */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-[#F8F9FA] text-gray-800 antialiased">

    <nav class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-100 sticky top-0 z-[60]">
        <div class="max-w-7xl mx-auto px-4 md:px-6 py-4 flex justify-between items-center">
            
            <div class="flex items-center gap-2 md:gap-3">
                <img src="{{ asset('image/logobrand.png') }}" alt="Logo" class="h-8 md:h-9 w-auto">
                <div class="font-black text-lg md:text-xl text-[#111827] tracking-tighter">
                    Inventaris<span class="text-blue-600">Ku</span>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-8">
                <div class="flex items-center gap-6">
                    <a href="{{ route('user.catalog') }}" 
                       class="{{ request()->routeIs('user.catalog') ? 'text-blue-600' : 'text-gray-400' }} hover:text-[#111827] text-sm font-bold uppercase tracking-widest transition">
                        Katalog
                    </a>
                    <a href="{{ route('user.history') }}" 
                       class="{{ request()->routeIs('user.history') ? 'text-blue-600' : 'text-gray-400' }} hover:text-[#111827] text-sm font-bold uppercase tracking-widest transition">
                        Riwayat
                    </a>
                </div>

                <div class="h-6 w-px bg-gray-100"></div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 px-3 py-1.5 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-[#111827] text-white flex items-center justify-center font-black text-xs">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="font-bold text-xs text-[#111827]">{{ Auth::user()->name }}</span>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-[10px] font-black text-red-500 hover:text-white hover:bg-red-500 border border-red-100 px-4 py-2 rounded-xl transition-all duration-300 uppercase tracking-widest">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <button id="menu-btn" class="md:hidden p-2 text-[#111827]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-gray-100 px-4 py-6 space-y-4 shadow-xl">
            <div class="flex flex-col gap-4">
                <a href="{{ route('user.catalog') }}" class="px-4 py-3 rounded-xl {{ request()->routeIs('user.catalog') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }} font-bold text-sm uppercase tracking-widest">
                    Katalog Barang
                </a>
                <a href="{{ route('user.history') }}" class="px-4 py-3 rounded-xl {{ request()->routeIs('user.history') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }} font-bold text-sm uppercase tracking-widest">
                    Riwayat Peminjaman
                </a>
            </div>
            
            <div class="h-px bg-gray-100 w-full my-4"></div>
            
            <div class="flex items-center justify-between px-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#111827] text-white flex items-center justify-center font-black">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="flex flex-col">
                        <span class="font-black text-sm text-[#111827]">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Siswa / User</span>
                    </div>
                </div>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p-3 text-red-500 bg-red-50 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="p-4 md:p-10 max-w-7xl mx-auto min-h-screen">
        @yield('content')
    </main>

    <footer class="text-center py-10 text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em]">
        &copy; 2026 <span class="text-gray-900">InventarisKu</span> &bull; All Rights Reserved.
    </footer>

    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>