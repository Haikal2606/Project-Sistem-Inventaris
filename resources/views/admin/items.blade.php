@extends('layouts.admin')

@section('content')
<div class="min-h-screen pb-12">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black text-[#111827] tracking-tighter uppercase">Master <span class="text-blue-600">Barang</span></h1>
            <p class="text-gray-400 text-sm mt-1 font-medium">Kelola dan pantau seluruh ketersediaan aset inventaris Anda.</p>
        </div>
        <button onclick="toggleModal()" class="bg-[#111827] hover:bg-black text-white px-8 py-4 rounded-2xl flex items-center gap-3 transition-all duration-300 shadow-xl shadow-gray-200 active:scale-95 group">
            <span class="text-xl group-hover:rotate-90 transition-transform duration-300">+</span>
            <span class="text-[10px] font-black uppercase tracking-[0.2em]">Tambah Barang Baru</span>
        </button>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] bg-gray-50/50">
                        <th class="py-6 px-8">Informasi Barang</th>
                        <th class="py-6 px-8">Kategori</th>
                        <th class="py-6 px-8 text-center">Stok Tersedia</th>
                        <th class="py-6 px-8 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($items as $item)
                    <tr class="group hover:bg-gray-50/50 transition duration-300">
                        <td class="py-6 px-8">
                            <div class="flex items-center gap-5">
                                {{-- Thumbnail Premium --}}
                                <div class="w-16 h-16 rounded-[1.25rem] overflow-hidden bg-gray-100 border border-gray-200 shadow-sm transition group-hover:scale-105 duration-300">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-gray-50 text-[10px] text-gray-300 font-bold uppercase tracking-tighter">
                                            <span>No</span>
                                            <span>Img</span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-black text-[#111827] text-base tracking-tight leading-tight">{{ $item->name }}</div>
                                    <div class="text-[10px] font-mono text-gray-400 mt-1 uppercase tracking-widest bg-gray-100 px-2 py-0.5 rounded-md inline-block">ID: {{ $item->code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-6 px-8 text-sm">
                            <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">
                                {{ $item->category->name ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td class="py-6 px-8 text-center">
                            <span class="text-xl font-black text-[#111827]">{{ $item->stock }}</span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase ml-1">Unit</span>
                        </td>
                        <td class="py-6 px-8 text-center">
                            <div class="flex justify-center gap-2">
                                <button onclick="editBarang({{ $item }})" class="p-2.5 bg-gray-100 hover:bg-[#111827] text-[#111827] hover:text-white rounded-xl transition-all duration-300" title="Edit Data">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2.5 bg-red-50 hover:bg-red-500 text-red-500 hover:text-white rounded-xl transition-all duration-300" title="Hapus Barang">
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
                        <td colspan="4" class="py-32 text-center text-gray-300">
                            <div class="text-5xl mb-4">📂</div>
                            <p class="text-sm font-bold uppercase tracking-[0.2em]">Belum ada data barang.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL PREMIUM --}}
<div id="modal-barang" class="fixed inset-0 bg-[#111827]/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 transition-all duration-300">
    <div class="bg-white rounded-[2.5rem] p-10 max-w-xl w-full shadow-2xl relative overflow-hidden animate-in fade-in zoom-in duration-300">
        {{-- Dekorasi Modal --}}
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-600/5 rounded-full"></div>
        
        <h2 id="modal-title" class="text-2xl font-black text-[#111827] tracking-tighter uppercase mb-8">Tambah <span class="text-blue-600">Barang</span></h2>
        
        <form id="form-barang" action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="method-field"></div>
            <div class="space-y-6">
                {{-- Preview & Upload --}}
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-3xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden">
                        <img id="preview" class="hidden w-full h-full object-cover">
                        <span id="placeholder-icon" class="text-2xl text-gray-300">📸</span>
                    </div>
                    <div class="flex-1">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Unggah Foto Produk</label>
                        <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(this)"
                               class="text-xs file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-[#111827] file:text-white hover:file:bg-black cursor-pointer">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Kode Identifikasi</label>
                        <input type="text" name="code" id="code" placeholder="BRG-001" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-[#111827] transition-all text-sm font-bold" required>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Kategori</label>
                        <select name="category_id" id="category_id" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-[#111827] transition-all text-sm font-bold" required>
                            <option value="">-- Pilih --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama Barang Lengkap</label>
                    <input type="text" name="name" id="name" placeholder="Contoh: MacBook Pro M2" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-[#111827] transition-all text-sm font-bold" required>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Jumlah Stok Saat Ini</label>
                    <input type="number" name="stock" id="stock" placeholder="0" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-[#111827] transition-all text-sm font-bold" required>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-10">
                <button type="button" onclick="toggleModal()" class="px-8 py-3.5 text-[10px] font-black text-gray-400 hover:text-[#111827] uppercase tracking-widest transition">Batal</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3.5 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 transition-all active:scale-95">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal() {
        const modal = document.getElementById('modal-barang');
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
        if(modal.classList.contains('hidden')) {
            document.getElementById('form-barang').reset();
            document.getElementById('preview').classList.add('hidden');
            document.getElementById('placeholder-icon').classList.remove('hidden');
            document.getElementById('method-field').innerHTML = '';
            document.getElementById('form-barang').action = "{{ route('admin.items.store') }}";
            document.getElementById('modal-title').innerHTML = "Tambah <span class='text-blue-600'>Barang</span>";
        }
    }

    function editBarang(item) {
        toggleModal();
        document.getElementById('modal-title').innerHTML = "Edit <span class='text-blue-600'>Barang</span>";
        document.getElementById('form-barang').action = "/admin/items/" + item.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('code').value = item.code;
        document.getElementById('name').value = item.name;
        document.getElementById('category_id').value = item.category_id;
        document.getElementById('stock').value = item.stock;

        if(item.image) {
            const preview = document.getElementById('preview');
            preview.src = "/storage/" + item.image;
            preview.classList.remove('hidden');
            document.getElementById('placeholder-icon').classList.add('hidden');
        }
    }

    function previewImage(input) {
        const preview = document.getElementById('preview');
        const icon = document.getElementById('placeholder-icon');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                icon.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection