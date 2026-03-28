@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-[#F8F9FA] pb-12 px-4 md:px-0"> {{-- Tambah padding horizontal di mobile --}}
    
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 md:mb-10 gap-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-black text-[#111827] tracking-tighter uppercase">
                Ringkasan <span class="text-blue-600">Sistem</span>
            </h1>
            <p class="text-gray-400 text-xs md:text-sm mt-1 font-medium italic">
                Selamat datang kembali, Admin. Berikut status hari ini.
            </p>
        </div>
        <div class="flex items-start md:items-center">
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-2">
                <span class="relative flex h-2 w-2 md:h-3 md:w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 md:h-3 md:w-3 bg-green-500"></span>
                </span>
                <span class="text-[9px] md:text-[10px] font-black text-[#111827] uppercase tracking-widest">System Online</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 mb-12">
        <div class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-blue-50 rounded-full opacity-50 transition-transform duration-500 group-hover:scale-150"></div>
            <div class="relative z-10 text-left">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-xl md:text-2xl shadow-lg mb-4 md:mb-6">📦</div>
                <h3 class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Total Inventaris</h3>
                <p class="text-3xl md:text-4xl font-black text-[#111827] leading-none">
                    {{ $totalBarang }} <span class="text-xs font-normal text-gray-400 uppercase">Unit</span>
                </p>
            </div>
        </div>

        <div class="group bg-[#111827] p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] shadow-xl hover:shadow-2xl transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-white/5 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10 text-left">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-amber-500 text-white rounded-2xl flex items-center justify-center text-xl md:text-2xl shadow-lg mb-4 md:mb-6">⏳</div>
                <h3 class="text-[9px] md:text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] mb-1">Approval Antrean</h3>
                <p class="text-3xl md:text-4xl font-black text-white leading-none">
                    {{ $menungguApproval }} <span class="text-xs font-normal text-gray-500 uppercase">Antrean</span>
                </p>
            </div>
        </div>

        <div class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-green-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10 text-left">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-green-500 text-white rounded-2xl flex items-center justify-center text-xl md:text-2xl shadow-lg mb-4 md:mb-6">🔄</div>
                <h3 class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Aktif Dipinjam</h3>
                <p class="text-3xl md:text-4xl font-black text-[#111827] leading-none">
                    {{ $sedangDipinjam }} <span class="text-xs font-normal text-gray-400 uppercase">Unit</span>
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] md:rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8 border-b border-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-black text-lg md:text-xl text-[#111827] tracking-tight">Perlu Persetujuan</h2>
                <p class="text-[10px] md:text-xs text-gray-400 font-medium italic">Tinjau permintaan peminjaman terbaru.</p>
            </div>
            <a href="{{ route('admin.borrowings') }}" class="w-full sm:w-auto text-center px-6 py-3 bg-gray-50 hover:bg-[#111827] hover:text-white text-[#111827] text-[10px] font-black uppercase tracking-[0.2em] rounded-xl transition-all duration-300 border border-gray-100">
                Lihat Semua Log
            </a>
        </div>
        
        <div class="overflow-x-auto scrollbar-hide">
            <table class="w-full text-left border-collapse min-w-[700px]"> {{-- min-w mencegah tabel hancur di HP --}}
                <thead>
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] bg-gray-50/50">
                        <th class="py-5 px-8">Staf Peminjam</th>
                        <th class="py-5 px-8">Detail Barang</th>
                        <th class="py-5 px-8">Waktu Pengajuan</th>
                        <th class="py-5 px-8 text-center">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($pengajuanTerbaru as $pinjam)
                    <tr class="hover:bg-gray-50/30 transition duration-300 group">
                        <td class="py-6 px-8">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center font-black text-[#111827] text-xs">
                                    {{ substr($pinjam->user->name, 0, 1) }}
                                </div>
                                <span class="font-bold text-[#111827] text-sm group-hover:text-blue-600 transition-colors">{{ $pinjam->user->name }}</span>
                            </div>
                        </td>
                        <td class="py-6 px-8">
                            <div class="text-sm font-bold text-[#111827]">{{ $pinjam->item->name }}</div>
                            <div class="text-[10px] font-mono text-gray-400 uppercase tracking-widest mt-0.5">{{ $pinjam->item->code }}</div>
                        </td>
                        <td class="py-6 px-8 text-xs text-gray-500 font-bold uppercase tracking-wider">
                            {{ $pinjam->created_at->format('d M Y') }}
                        </td>
                        <td class="py-6 px-8">
                            <div class="flex justify-center gap-2">
                                <form action="{{ route('admin.borrowings.update', [$pinjam->id, 'approved']) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-md transition active:scale-95">
                                        Setuju
                                    </button>
                                </form>

                                <form action="{{ route('admin.borrowings.update', [$pinjam->id, 'rejected']) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="bg-gray-100 hover:bg-red-500 hover:text-white text-gray-400 px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest transition active:scale-95">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center">
                            <div class="text-4xl mb-3 grayscale opacity-30">📦</div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Antrean sedang kosong</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection