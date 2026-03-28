@extends('layouts.admin')

@section('content')
<div class="min-h-screen pb-12">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-[#111827] tracking-tighter uppercase">Logistik & <span class="text-blue-600">Approval</span></h1>
        <p class="text-gray-400 text-sm mt-1 font-medium">Validasi pengajuan peminjaman dan pantau status pengembalian aset.</p>
    </div>

    <div class="grid grid-cols-1 gap-10">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-amber-200">⏳</div>
                    <div>
                        <h2 class="font-black text-[#111827] text-lg tracking-tight leading-none">Antrean Persetujuan</h2>
                        <span class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Membutuhkan Tindakan</span>
                    </div>
                </div>
                <span class="bg-amber-100 text-amber-700 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter">
                    {{ $pending->count() }} Permintaan
                </span>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($pending as $p)
                    <div class="group bg-white border border-gray-100 p-6 rounded-[2rem] hover:shadow-xl hover:shadow-gray-100 hover:border-blue-100 transition-all duration-300 relative overflow-hidden">
                        <div class="flex items-start justify-between relative z-10">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-[#111827] rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg group-hover:bg-blue-600 transition-colors duration-300">
                                    {{ strtoupper(substr($p->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-black text-[#111827] text-base leading-tight">{{ $p->user->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Staff Pemohon</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-medium italic">{{ $p->item->name }}</span>
                                <span class="font-black text-[#111827]">{{ $p->amount }} <span class="text-[10px] text-gray-400">UNIT</span></span>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <form action="{{ route('admin.borrowings.update', [$p->id, 'approved']) }}" method="POST" class="flex-1">
                                @csrf @method('PATCH')
                                <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition shadow-lg shadow-blue-100 active:scale-95">Setujui</button>
                            </form>
                            <form action="{{ route('admin.borrowings.update', [$p->id, 'rejected']) }}" method="POST" class="flex-1">
                                @csrf @method('PATCH')
                                <button type="submit" class="w-full py-3 bg-gray-100 hover:bg-red-500 hover:text-white text-gray-500 text-[10px] font-black uppercase tracking-widest rounded-xl transition active:scale-95">Tolak</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-10 text-center">
                        <div class="text-4xl mb-2 grayscale opacity-30">☕</div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Semua pengajuan telah diproses</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-100 text-lg">📦</div>
                <div>
                    <h2 class="font-black text-[#111827] text-lg tracking-tight leading-none">Aset Luar</h2>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Barang yang belum dikembalikan</span>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] bg-gray-50/50">
                            <th class="py-6 px-8">Peminjam</th>
                            <th class="py-6 px-8 text-center">Detail Aset</th>
                            <th class="py-6 px-8 text-center">Waktu Pinjam</th>
                            <th class="py-6 px-8 text-right">Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($approved as $a)
                        <tr class="group hover:bg-gray-50/30 transition duration-300">
                            <td class="py-6 px-8">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center font-black text-[#111827] text-xs">
                                        {{ substr($a->user->name, 0, 1) }}
                                    </div>
                                    <span class="font-bold text-[#111827]">{{ $a->user->name }}</span>
                                </div>
                            </td>
                            <td class="py-6 px-8 text-center">
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg font-black text-[10px] uppercase tracking-tighter border border-blue-100">
                                    {{ $a->item->name }}
                                </span>
                            </td>
                            <td class="py-6 px-8 text-center text-gray-500 font-bold text-[11px]">
                                {{ \Carbon\Carbon::parse($a->borrow_date)->isoFormat('D MMMM YYYY') }}
                            </td>
                            <td class="py-6 px-8 text-right">
                                <form action="{{ route('admin.borrowings.update', [$a->id, 'returned']) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-5 py-2.5 bg-[#111827] hover:bg-blue-600 text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-md active:scale-95">
                                        Konfirmasi Kembali
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-24 text-center">
                                <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em]">Seluruh aset berada di dalam gudang</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection