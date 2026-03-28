@extends('layouts.admin')

@section('content')
<div class="min-h-screen pb-12 px-4 md:px-0">
    <div class="mb-8 md:mb-10">
        <h1 class="text-2xl md:text-3xl font-black text-[#111827] tracking-tighter uppercase">
            Manajemen <span class="text-blue-600">Kategori</span>
        </h1>
        <p class="text-gray-400 text-xs md:text-sm mt-1 font-medium italic leading-relaxed">
            Klasifikasikan aset inventaris untuk pengarsipan yang lebih rapi.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-10 items-start">
        
        <div class="bg-[#111827] p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] shadow-xl shadow-gray-200 lg:sticky lg:top-28 order-1">
            <div class="flex items-center gap-3 mb-6 md:mb-8">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-xl shadow-lg shadow-blue-900/40">📁</div>
                <h3 id="form-title" class="font-black text-white uppercase tracking-widest text-[10px] md:text-xs">Input Kategori</h3>
            </div>

            <form id="form-category" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5 md:space-y-6">
                @csrf
                <div id="method-field"></div>
                
                <div class="space-y-2">
                    <label class="block text-[9px] md:text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-1">Nama Kategori</label>
                    <input type="text" name="name" id="name" required placeholder="Misal: Perangkat Keras" 
                           class="w-full px-5 py-3.5 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:bg-white/10 focus:ring-2 focus:ring-blue-500 outline-none transition-all font-bold text-sm">
                </div>

                <div class="space-y-2">
                    <label class="block text-[9px] md:text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-1">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="3" placeholder="Jelaskan kategori ini..." 
                              class="w-full px-5 py-3.5 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:bg-white/10 focus:ring-2 focus:ring-blue-500 outline-none transition-all font-bold text-sm leading-relaxed"></textarea>
                </div>

                <div class="flex flex-col gap-3 pt-2">
                    <button type="submit" class="w-full bg-blue-600 text-white font-black text-[10px] uppercase tracking-[0.2em] py-4 rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-900/20 active:scale-95">
                        Simpan Perubahan
                    </button>
                    <button type="button" onclick="resetForm()" id="btn-cancel" class="hidden w-full bg-white/5 text-gray-400 font-black text-[10px] uppercase tracking-[0.2em] py-4 rounded-2xl hover:bg-white/10 transition-all active:scale-95">
                        Batalkan Edit
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-[2rem] md:rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden order-2">
            <div class="overflow-x-auto scrollbar-hide">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead>
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] bg-gray-50/50">
                            <th class="py-6 px-6 md:px-8">Klasifikasi & Deskripsi</th>
                            <th class="py-6 px-4 text-center font-black">Volume</th>
                            <th class="py-6 px-6 md:px-8 text-right font-black">Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($categories as $cat)
                        <tr class="group hover:bg-gray-50/50 transition duration-300">
                            <td class="py-6 px-6 md:px-8">
                                <div class="font-black text-[#111827] text-base tracking-tight">{{ $cat->name }}</div>
                                <div class="text-xs text-gray-400 mt-1 max-w-[150px] md:max-w-xs truncate italic group-hover:text-gray-500">
                                    {{ $cat->description ?? 'Tidak ada deskripsi' }}
                                </div>
                            </td>
                            <td class="py-6 px-4 text-center">
                                <span class="px-3 md:px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-[9px] md:text-[10px] font-black uppercase tracking-widest border border-blue-100 whitespace-nowrap">
                                    {{ $cat->items_count }} Items
                                </span>
                            </td>
                            <td class="py-6 px-6 md:px-8 text-right">
                                <div class="flex justify-end gap-2">
                                    <button onclick="editCategory({{ $cat }})" 
                                            class="p-2.5 bg-gray-100 hover:bg-[#111827] text-[#111827] hover:text-white rounded-xl transition-all duration-300" 
                                            title="Ubah">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2.5 2.5 0 113.536 3.536L12 14.036H8v-4z" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-red-50 hover:bg-red-500 text-red-500 hover:text-white rounded-xl transition-all duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-20 text-center">
                                <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Katalog Kosong</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function editCategory(cat) {
        const title = document.getElementById('form-title');
        title.innerText = "Edit Kategori";
        title.classList.add('text-blue-500');
        
        document.getElementById('form-category').action = "/admin/categories/" + cat.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('name').value = cat.name;
        document.getElementById('description').value = cat.description;
        document.getElementById('btn-cancel').classList.remove('hidden');
        
        // Perbaikan: Scroll ke form agar user mobile tahu form sudah terisi data edit
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetForm() {
        const title = document.getElementById('form-title');
        title.innerText = "Input Kategori";
        title.classList.remove('text-blue-500');
        
        document.getElementById('form-category').action = "{{ route('admin.categories.store') }}";
        document.getElementById('method-field').innerHTML = '';
        document.getElementById('form-category').reset();
        document.getElementById('btn-cancel').classList.add('hidden');
    }
</script>
@endsection