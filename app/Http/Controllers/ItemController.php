<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Tambahkan ini untuk manajemen file

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->latest()->get();
        $categories = Category::all();
        return view('admin.items', compact('items', 'categories'));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:items',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048' // Validasi gambar
        ]);

        $data = $request->only(['name', 'code', 'category_id', 'stock']);

        // Logika Upload Gambar
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($data);

        return back()->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, Item $item) 
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->only(['name', 'category_id', 'stock']);

        // Logika Update Gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return back()->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy(Item $item) 
    {
        // Hapus file gambar dari storage sebelum menghapus data di database
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();
        return back()->with('success', 'Barang berhasil dihapus!');
    }
}