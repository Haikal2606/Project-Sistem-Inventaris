@extends('layouts.admin')

@section('content')
<div class="min-h-screen pb-12">
    <div class="no-print flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
        <div>
            <h1 class="text-3xl font-black text-[#111827] tracking-tighter uppercase">Laporan & <span class="text-blue-600">Analitik</span></h1>
            <p class="text-gray-400 text-sm mt-1 font-medium italic">Periode: {{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}</p>
        </div>
        
        <div class="flex flex-wrap gap-4">
            <form action="{{ route('admin.reports') }}" method="GET" class="flex gap-2 items-center bg-white px-4 py-2 rounded-2xl border border-gray-100 shadow-sm">
                <input type="date" name="start_date" value="{{ $start->format('Y-m-d') }}" class="text-xs font-bold border-none focus:ring-0 bg-transparent uppercase">
                <span class="text-gray-300 font-black text-[10px]">TO</span>
                <input type="date" name="end_date" value="{{ $end->format('Y-m-d') }}" class="text-xs font-bold border-none focus:ring-0 bg-transparent uppercase">
                <button type="submit" class="ml-2 bg-[#111827] text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition">Filter</button>
            </form>

            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] flex items-center gap-3 shadow-xl shadow-blue-100 transition-all active:scale-95">
                <span>🖨️</span> Ekspor PDF
            </button>
        </div>
    </div>

    <div class="hidden print:block mb-12 border-b-4 border-[#111827] pb-6">
        <div class="flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-black text-[#111827] tracking-tighter uppercase">Inventaris<span class="text-blue-600">Ku</span></h1>
                <p class="text-sm font-bold text-gray-500 uppercase tracking-widest">Laporan Aktivitas Aset Digital</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Dicetak Pada</p>
                <p class="text-sm font-bold">{{ now()->format('d F Y, H:i') }}</p>
            </div>
        </div>
        <div class="mt-8 text-center bg-gray-50 py-3 rounded-xl border border-gray-100">
            <p class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-400">Ringkasan Periode</p>
            <p class="text-lg font-black text-[#111827]">{{ $start->format('d F Y') }} — {{ $end->format('d F Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-50 rounded-full opacity-50"></div>
            <div class="relative z-10">
                <h3 class="font-black text-[#111827] mb-8 text-xs uppercase tracking-[0.2em] flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Visualisasi Tren Peminjaman
                </h3>
                <div class="h-72">
                    <canvas id="loanChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-[#111827] p-8 rounded-[2.5rem] shadow-xl shadow-gray-200 text-white relative overflow-hidden">
             <div class="absolute right-0 bottom-0 w-32 h-32 bg-white/5 rounded-full -mb-10 -mr-10"></div>
             <h3 class="font-black text-gray-400 mb-8 text-[10px] uppercase tracking-[0.3em] relative z-10">Most Borrowed Assets</h3>
             <div class="space-y-6 relative z-10">
                @foreach($topItems as $item)
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-bold text-white tracking-tight group-hover:text-blue-400 transition-colors">{{ $item->name }}</span>
                        <span class="text-[10px] font-black bg-blue-600 px-2 py-1 rounded-md">{{ $item->borrowings_count }}x</span>
                    </div>
                    <div class="w-full bg-white/10 h-1.5 rounded-full overflow-hidden">
                        @php $percent = $topItems->first()->borrowings_count > 0 ? ($item->borrowings_count / $topItems->first()->borrowings_count) * 100 : 0; @endphp
                        <div class="bg-blue-500 h-full rounded-full transition-all duration-1000" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
                @endforeach
             </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center gap-3">
             <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-lg">📊</div>
             <h3 class="font-black text-[#111827] text-xs uppercase tracking-[0.2em]">Data Rekapitulasi Bulanan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] bg-gray-50/50">
                        <th class="py-6 px-8">Bulan Operasional</th>
                        <th class="py-6 px-8 text-center">Total Pengajuan</th>
                        <th class="py-6 px-8 text-center">Berhasil Kembali</th>
                        <th class="py-6 px-8 text-center">Outstanding</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($monthlyRecap as $recap)
                    <tr class="group hover:bg-gray-50/30 transition duration-300 font-bold text-sm">
                        <td class="py-6 px-8 text-[#111827]">{{ $recap->month }}</td>
                        <td class="py-6 px-8 text-center text-gray-500">{{ $recap->total }}</td>
                        <td class="py-6 px-8 text-center">
                            <span class="text-green-600 bg-green-50 px-3 py-1 rounded-lg">{{ $recap->returned }}</span>
                        </td>
                        <td class="py-6 px-8 text-center">
                            <span class="{{ $recap->pending > 0 ? 'text-red-500 bg-red-50' : 'text-gray-300' }} px-3 py-1 rounded-lg">
                                {{ $recap->pending }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        .print-only { display: block !important; }
        body { background: white !important; color: black !important; }
        .bg-[#111827] { background-color: #f8fafc !important; color: black !important; border: 1px solid #e2e8f0 !important; }
        .text-white { color: black !important; }
        .rounded-[2.5rem], .rounded-2xl { rounded: 0.5rem !important; }
        canvas { max-width: 100% !important; height: 300px !important; }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('loanChart').getContext('2d');
        
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.2)');
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData->pluck('date')) !!},
                datasets: [{
                    label: 'Peminjaman',
                    data: {!! json_encode($chartData->pluck('count')) !!},
                    borderColor: '#2563eb',
                    borderWidth: 4,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { borderDash: [5, 5], color: '#f1f5f9' }, ticks: { font: { weight: '700' } } },
                    x: { grid: { display: false }, ticks: { font: { weight: '700' } } }
                }
            }
        });
    });
</script>
@endsection