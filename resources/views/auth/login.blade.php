<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InventarisKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FA] min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="max-w-4xl w-full bg-white rounded-[2rem] md:rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden flex flex-col md:flex-row border border-white">
        
        <div class="md:w-5/12 bg-[#111827] p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-blue-600/20 rounded-full blur-[100px]"></div>
            
            <div class="relative z-10">
                <div class="mb-6 md:mb-10 flex items-center gap-3">
                    <img src="{{ asset('image/logobrand.png') }}" alt="Logo" class="h-8 md:h-10 w-auto">
                    <span class="text-lg font-bold tracking-tight">Inventaris<span class="text-blue-400">Ku</span></span>
                </div>

                <h2 class="text-2xl md:text-4xl font-extrabold tracking-tighter leading-tight mb-4 md:mb-6">
                    Kelola Inventaris <br class="hidden md:block"> <span class="text-blue-400">Lebih Cerdas.</span>
                </h2>
                <p class="text-gray-400 text-xs md:text-sm leading-relaxed max-w-xs opacity-80">
                    Sistem peminjaman barang terintegrasi untuk tim produktif.
                </p>
            </div>

            <div class="relative z-10 pt-8 hidden md:block">
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <div class="w-7 h-7 rounded-full border-2 border-[#111827] bg-gray-600"></div>
                        <div class="w-7 h-7 rounded-full border-2 border-[#111827] bg-gray-500"></div>
                    </div>
                    <p class="text-[10px] text-gray-400 font-medium italic">
                        Trusted by 1,000+ users.
                    </p>
                </div>
            </div>
        </div>

        <div class="md:w-7/12 p-8 md:p-14 bg-white flex flex-col justify-center">
            <div class="mb-8 md:mb-10">
                <h3 class="text-xl md:text-2xl font-black text-[#111827] tracking-tight">Selamat Datang</h3>
                <p class="text-gray-400 text-xs md:text-sm mt-1">Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Daftar</a>
                </p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                
                @if ($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-xl text-[11px] font-bold border border-red-100">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label class="block text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Email</label>
                    <input type="email" name="email" required value="{{ old('email') }}" 
                           placeholder="nama@email.com" 
                           class="w-full px-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-2 focus:ring-[#111827] outline-none transition-all text-sm">
                </div>

                <div class="space-y-1.5">
                    <div class="flex justify-between items-center px-1">
                        <label class="block text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Password</label>
                        <a href="#" class="text-[9px] font-bold text-gray-400 hover:text-blue-600 uppercase tracking-widest">Lupa?</a>
                    </div>
                    <input type="password" name="password" required 
                           placeholder="••••••••" 
                           class="w-full px-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-2 focus:ring-[#111827] outline-none transition-all text-sm">
                </div>

                <div class="flex items-center ml-1">
                    <label class="flex items-center text-xs text-gray-500 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#111827] focus:ring-[#111827] mr-2 transition"> 
                        Ingat sesi saya
                    </label>
                </div>

                <button type="submit" class="w-full bg-[#111827] hover:bg-black text-white font-black py-4 rounded-xl md:rounded-2xl shadow-lg transition-all active:scale-[0.97] uppercase text-[10px] tracking-[0.2em]">
                    Masuk Sekarang
                </button>
            </form>
        </div>
    </div>

</body>
</html>