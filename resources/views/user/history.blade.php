@extends('layouts.user')

@section('content')
<div class="min-h-screen bg-[#F8F9FA] pb-12">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-[#111827] tracking-tighter">RIWAYAT <span class="text-blue-600">PINJAMAN</span></h1>
        <p class="text-gray-400 text-sm mt-1">Pantau status pengajuan dan pengembalian barang Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">🕒</div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Menunggu Konfirmasi</p>
                <p class="text-xl font-black text-[#111827]">{{ $history->where('status', 'pending')->count() }} <span class="text-xs font-normal text-gray-400">Unit</span></p>
            </div>
        </div>
        <div class="bg-[#111827] p-6 rounded-[2rem] shadow-xl shadow-gray-200 flex items-center gap-4 text-white">
            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-xl">📦</div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest text-blue-400">Sedang Dipinjam</p>
                <p class="text-xl font-black">{{ $history->where('status', 'approved')->count() }} <span class="text-xs font-normal text-gray-500">Unit</span></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl">✅</div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sudah Kembali</p>
                <p class="text-xl font-black text-[#111827]">{{ $history->where('status', 'returned')->count() }} <span class="text-xs font-normal text-gray-400">Unit</span></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                        <th class="py-6 px-8">Barang</th>
                        <th class="py-6 px-8">Jumlah</th>
                        <th class="py-6 px-8">Tanggal Pinjam</th>
                        <th class="py-6 px-8 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($history as $row)
                    <tr class="hover:bg-gray-50/50 transition duration-300">
                        <td class="py-6 px-8">
                            <div class="flex items-center gap-4">
                                {{-- Thumbnail Mini --}}
                                <div class="w-12 h-12 rounded-xl bg-gray-100 overflow-hidden border border-gray-50">
                                    @if($row->item->image)
                                        <img src="{{ asset('storage/' . $row->item->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-lg opacity-30">📦</div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-black text-[#111827]">{{ $row->item->name }}</div>
                                    <div class="text-[10px] font-mono text-gray-400 uppercase tracking-widest">{{ $row->item->code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-6 px-8">
                            <span class="font-black text-[#111827]">{{ $row->amount }}</span> <small class="text-gray-400">Unit</small>
                        </td>
                        <td class="py-6 px-8">
                            <div class="text-sm font-bold text-gray-700">{{ $row->created_at->format('d M Y') }}</div>
                            <div class="text-[10px] text-gray-400">{{ $row->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="py-6 px-8">
                            <div class="flex justify-center">
                                @if($row->status == 'pending')
                                    <span class="px-4 py-1.5 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-tighter border border-amber-100">
                                        Menunggu
                                    </span>
                                @elseif($row->status == 'approved')
                                    <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-tighter border border-blue-100">
                                        Dipinjam
                                    </span>
                                @elseif($row->status == 'rejected')
                                    <span class="px-4 py-1.5 bg-red-50 text-red-600 rounded-full text-[10px] font-black uppercase tracking-tighter border border-red-100">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="px-4 py-1.5 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase tracking-tighter border border-green-100">
                                        Selesai
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center">
                            <div class="text-4xl mb-4">📜</div>
                            <p class="text-gray-400 font-medium">Belum ada riwayat peminjaman.</p>
                            <a href="{{ route('user.catalog') }}" class="text-blue-600 text-xs font-black uppercase tracking-widest mt-4 inline-block hover:underline">Pinjam Barang Sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection