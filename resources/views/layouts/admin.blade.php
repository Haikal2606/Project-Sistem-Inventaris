<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - InventarisKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FA] text-[#111827] flex h-screen overflow-hidden antialiased" x-data="{ sidebarOpen: false }">

    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden">
    </div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 w-72 bg-[#111827] text-white flex flex-col shadow-2xl z-50 transition-transform duration-300 lg:static lg:translate-x-0">
        
        {{-- Efek Cahaya Halus di Sidebar --}}
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-20">
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-blue-600 rounded-full blur-[80px]"></div>
        </div>

        <div class="p-8 mb-4 relative z-10 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('image/logobrand.png') }}" alt="Logo" class="h-9 w-auto">
                <div class="flex flex-col">
                    <span class="font-black text-lg tracking-tighter leading-none">Inventaris<span class="text-blue-500">Ku</span></span>
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em] mt-1">Admin Panel</span>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden p-2 text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex-1 px-4 space-y-2 overflow-y-auto relative z-10">
            <p class="text-[10px] font-black text-gray-600 uppercase tracking-[0.2em] px-4 mb-4">Main Menu</p>
            
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span class="text-lg">📊</span>
                <span class="text-sm font-bold tracking-tight">Dashboard</span>
            </a>

            <a href="{{ route('admin.items') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.items') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span class="text-lg">📦</span>
                <span class="text-sm font-bold tracking-tight">Master Barang</span>
            </a>

            <a href="{{ route('admin.categories') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.categories') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span class="text-lg">📁</span>
                <span class="text-sm font-bold tracking-tight">Kategori</span>
            </a>

            <div class="pt-4">
                <p class="text-[10px] font-black text-gray-600 uppercase tracking-[0.2em] px-4 mb-4">Persetujuan</p>
                <a href="{{ route('admin.borrowings') }}" 
                   class="flex items-center justify-between px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.borrowings') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">🔔</span>
                        <span class="text-sm font-bold tracking-tight">Approval</span>
                    </div>
                </a>
            </div>

            <a href="{{ route('admin.reports') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.reports') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span class="text-lg">📜</span>
                <span class="text-sm font-bold tracking-tight">Laporan</span>
            </a>
        </nav>

        <div class="p-6 mt-auto border-t border-white/5 bg-black/20">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-black text-xs text-white">A</div>
                <div class="flex flex-col overflow-hidden">
                    <span class="text-xs font-bold truncate">Administrator</span>
                    <span class="text-[10px] text-gray-500 truncate">admin@inventarisku.id</span>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 p-4 md:p-6 flex justify-between items-center z-20">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl bg-gray-50 text-[#111827]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h2 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Halaman Kontrol</h2>
                    <div class="text-sm font-bold text-[#111827]">Sistem Manajemen Aset v2.0</div>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <div class="flex items-center gap-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-[10px] font-black text-red-500 hover:text-white hover:bg-red-500 border border-red-100 px-4 md:px-5 py-2.5 rounded-xl transition-all duration-300 uppercase tracking-widest active:scale-95">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 md:p-10 overflow-y-auto">
            @yield('content')
        </main>
    </div>

</body>
</html>