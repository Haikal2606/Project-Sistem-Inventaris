<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - InventarisKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FA] min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="max-w-4xl w-full bg-white rounded-[2rem] md:rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden flex flex-col md:flex-row-reverse border border-white">
        
        <div class="md:w-5/12 bg-[#111827] p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-600/20 rounded-full blur-[100px]"></div>
            
            <div class="relative z-10 text-left md:text-right">
                <div class="mb-6 md:mb-10 flex items-center gap-3 justify-start md:justify-end">
                    <span class="text-lg font-bold tracking-tight">Inventaris<span class="text-blue-400">Ku</span></span>
                    <img src="{{ asset('image/logobrand.png') }}" alt="Logo" class="h-8 md:h-10 w-auto">
                </div>

                <h2 class="text-2xl md:text-4xl font-extrabold tracking-tighter leading-tight mb-4 md:mb-6">
                    Mulai Langkah <br class="hidden md:block"> <span class="text-blue-400">Baru Anda.</span>
                </h2>
                <p class="text-gray-400 text-xs md:text-sm leading-relaxed max-w-xs md:ml-auto opacity-80">
                    Akses kemudahan manajemen aset dalam satu genggaman.
                </p>
            </div>

            <div class="relative z-10 pt-8 hidden md:flex justify-end">
                <div class="bg-white/5 backdrop-blur-md p-3 rounded-2xl border border-white/10">
                    <p class="text-[10px] text-gray-300 font-medium">
                        Daftar hanya <span class="text-blue-400 font-bold">1 menit.</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="md:w-7/12 p-8 md:p-14 bg-white flex flex-col justify-center">
            <div class="mb-8">
                <h3 class="text-xl md:text-2xl font-black text-[#111827] tracking-tight">Buat Akun Baru</h3>
                <p class="text-gray-400 text-xs md:text-sm mt-1">Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk</a>
                </p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4 md:space-y-5">
                @csrf
                
                @if ($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-xl text-[11px] font-bold border border-red-100">
                        <ul class="list-disc ml-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label class="block text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Nama Lengkap</label>
                    <input type="text" name="name" required value="{{ old('name') }}" 
                           placeholder="Nama lengkap Anda" 
                           class="w-full px-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-2 focus:ring-[#111827] outline-none transition-all text-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Alamat Email</label>
                    <input type="email" name="email" required value="{{ old('email') }}" 
                           placeholder="nama@email.com" 
                           class="w-full px-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-2 focus:ring-[#111827] outline-none transition-all text-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Password</label>
                    <input type="password" name="password" required 
                           placeholder="Minimal 8 karakter" 
                           class="w-full px-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-2 focus:ring-[#111827] outline-none transition-all text-sm">
                </div>

                <button type="submit" class="w-full bg-[#111827] hover:bg-black text-white font-black py-4 rounded-xl md:rounded-2xl shadow-lg transition-all active:scale-[0.97] uppercase text-[10px] tracking-[0.2em] mt-2">
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-[9px] md:text-[10px] text-gray-400 leading-relaxed italic">
                    Dengan mendaftar, Anda menyetujui <br class="md:hidden">
                    <a href="#" class="underline hover:text-[#111827]">Syarat & Ketentuan</a> yang berlaku.
                </p>
            </div>
        </div>
    </div>

</body>
</html>