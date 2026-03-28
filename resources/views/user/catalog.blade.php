@extends('layouts.user')

@section('content')
<div class="min-h-screen bg-[#F8F9FA] pb-12">
    
    <div class="bg-[#111827] pt-12 md:pt-16 pb-20 md:pb-24 px-4 mb-[-60px] md:mb-[-80px]">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl md:text-5xl font-black text-white mb-3 md:mb-4 tracking-tighter">
                E-INVENTORY <span class="text-blue-500">CATALOG</span>
            </h1>
            <p class="text-gray-400 max-w-lg mx-auto text-xs md:text-base opacity-80 leading-relaxed">
                Temukan dan pinjam peralatan kantor dengan sistem manajemen inventaris terbaru kami.
            </p>
        </div>
    </div>

    <div class="container mx-auto px-4">
        <form action="{{ route('user.catalog') }}" method="GET" 
              class="bg-white/95 backdrop-blur-md p-2 md:p-3 rounded-2xl md:rounded-3xl shadow-xl border border-white mb-8 md:mb-12 sticky top-4 z-40 transition-all duration-300">
            
            <div class="flex flex-col gap-2 md:flex-row md:items-center">
                
                <div class="flex gap-2 w-full md:flex-1">
                    <div class="relative flex-grow">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm">🔍</span>
                        <input type="text" name="search" placeholder="Cari barang..." value="{{ request('search') }}" 
                               class="w-full pl-10 pr-4 py-3 bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-600 rounded-xl md:rounded-2xl text-sm transition-all outline-none font-medium">
                    </div>
                    
                    <button type="submit" 
                            class="md:hidden bg-[#111827] text-white px-5 rounded-xl flex items-center justify-center shadow-lg active:scale-90 transition-all">
                        <span class="text-sm">➔</span>
                    </button>
                </div>
                
                <div class="flex gap-2 w-full md:w-auto">
                    <div class="w-full md:w-56">
                        <select name="category" 
                                class="w-full py-3 bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-600 rounded-xl md:rounded-2xl text-xs md:text-sm text-gray-600 font-bold outline-none cursor-pointer transition-all">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <button type="submit" 
                            class="hidden md:flex bg-[#111827] hover:bg-blue-600 text-white font-black px-8 py-3 rounded-2xl transition-all duration-300 shadow-lg active:scale-95 items-center justify-center uppercase text-[10px] tracking-[0.2em]">
                        Terapkan
                    </button>
                </div>

            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 md:gap-8">
            @forelse($items as $item)
            <div class="group bg-white rounded-[2rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col">
                
                <div class="relative h-56 md:h-64 w-full bg-gray-50 overflow-hidden">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100">
                            <span class="text-4xl md:text-5xl opacity-20">📦</span>
                        </div>
                    @endif
                    
                    <div class="absolute top-4 left-4">
                        <span class="bg-[#111827]/90 backdrop-blur-md text-white text-[9px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-xl">
                            {{ $item->category->name ?? 'General' }}
                        </span>
                    </div>

                    @if($item->stock <= 0)
                    <div class="absolute inset-0 bg-white/60 backdrop-blur-[2px] flex items-center justify-center">
                        <span class="bg-red-600 text-white text-[10px] font-black px-4 py-2 rounded-xl rotate-[-5deg] shadow-lg uppercase">Stok Habis</span>
                    </div>
                    @endif
                </div>

                <div class="p-5 md:p-6 flex flex-col flex-1">
                    <div class="mb-4">
                        <h3 class="text-lg md:text-xl font-black text-[#111827] leading-tight group-hover:text-blue-600 transition-colors line-clamp-2">
                            {{ $item->name }}
                        </h3>
                        <p class="text-[10px] font-mono text-gray-400 mt-1 uppercase tracking-widest">{{ $item->code }}</p>
                    </div>
                    
                    <div class="mt-auto flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-[9px] text-gray-400 font-black uppercase tracking-widest">Tersedia</span>
                            <span class="text-xl md:text-2xl font-black text-[#111827] leading-none">{{ $item->stock }} <small class="text-[10px] font-normal text-gray-400">Unit</small></span>
                        </div>
                        
                        @if($item->stock > 0)
                            <button onclick="openModal('{{ $item->id }}', '{{ $item->name }}', {{ $item->stock }})" 
                                    class="h-10 w-10 md:h-12 md:w-12 bg-[#111827] hover:bg-blue-600 text-white rounded-xl md:rounded-2xl flex items-center justify-center transition-all duration-300 shadow-lg group-hover:scale-110 active:scale-90">
                                <span class="text-xl">➔</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-16 bg-white rounded-[2rem] border-2 border-dashed border-gray-100 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Barang tidak ditemukan</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<div id="borrowModal" class="fixed inset-0 bg-[#111827]/90 backdrop-blur-xl hidden z-[100] flex items-end md:items-center justify-center p-0 md:p-4">
    <div class="bg-white rounded-t-[2.5rem] md:rounded-[2.5rem] max-w-md w-full p-8 md:p-10 shadow-2xl relative overflow-hidden transition-all duration-300 transform translate-y-0">
        
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-50 rounded-full opacity-50"></div>

        <h2 class="text-2xl md:text-3xl font-black text-[#111827] mb-1">Pinjam Barang</h2>
        <p class="text-gray-500 text-[11px] mb-8 font-medium italic">Tentukan jumlah unit yang Anda butuhkan.</p>
        
        <form action="{{ route('user.borrow') }}" method="POST">
            @csrf
            <input type="hidden" name="item_id" id="modal_item_id">
            
            <div class="space-y-5 relative">
                <div>
                    <label class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-1">Detail Barang</label>
                    <input type="text" id="modal_item_name" readonly 
                           class="w-full border-none bg-gray-50 text-[#111827] font-black p-4 rounded-xl md:rounded-2xl text-sm">
                </div>

                <div>
                    <label class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-1">Kuantitas</label>
                    <div class="relative">
                        <input type="number" name="amount" value="1" min="1" id="modal_max_stock" required 
                               class="w-full border-2 border-gray-100 focus:border-[#111827] focus:ring-0 p-4 rounded-xl md:rounded-2xl text-xl font-black">
                        <span class="absolute right-4 top-4 text-[10px] font-black text-blue-600 uppercase">Unit</span>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-3 ml-1 font-bold">Stok saat ini: <span id="stock_info" class="text-blue-600"></span></p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-3 mt-8 md:mt-10">
                <button type="submit" 
                        class="order-1 md:order-2 w-full py-4 bg-[#111827] hover:bg-blue-600 text-white font-black text-xs uppercase tracking-widest rounded-xl md:rounded-2xl shadow-xl transition-all active:scale-95">
                    Konfirmasi Pinjaman
                </button>
                <button type="button" onclick="closeModal()" 
                        class="order-2 md:order-1 w-full py-4 text-gray-400 font-black text-xs uppercase tracking-widest hover:text-red-500 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id, name, stock) {
        const modal = document.getElementById('borrowModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        document.getElementById('modal_item_id').value = id;
        document.getElementById('modal_item_name').value = name;
        document.getElementById('modal_max_stock').max = stock;
        document.getElementById('stock_info').innerText = stock + ' Unit Tersedia';
    }

    function closeModal() {
        document.getElementById('borrowModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endsection