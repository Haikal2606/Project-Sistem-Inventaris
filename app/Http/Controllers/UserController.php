<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Ambil kategori untuk filter di samping/atas
        $categories = Category::all();

        // Ambil barang yang stoknya tersedia (opsional: filter stok > 0)
        $query = Item::with('category');

        // Fitur Cari (jika user mencari barang)
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter Kategori
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $items = $query->latest()->get();

        return view('user.catalog', compact('items', 'categories'));
    }

    public function history()
{
    // 1. Ambil data riwayat dari database
    // Sesuaikan 'Borrow' dengan nama Model peminjaman Anda
    $history = Borrowing::with('item')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();

    // 2. Kirim variabel $history ke view menggunakan compact()
    return view('user.history', compact('history'));
}

public function borrow(Request $request)
{
    $request->validate([
        'item_id' => 'required|exists:items,id',
        'amount' => 'required|integer|min:1',
    ]);

    // Cek apakah stok mencukupi sebelum mengajukan
    $item = \App\Models\Item::find($request->item_id);
    if ($item->stock < $request->amount) {
        return back()->with('error', 'Stok tidak mencukupi untuk jumlah yang diminta.');
    }

    Borrowing::create([
        'user_id' => Auth::id(),
        'item_id' => $request->item_id,
        'amount' => $request->amount,
        'status' => 'pending', // Default status menunggu persetujuan admin
    ]);

    return back()->with('success', 'Permintaan peminjaman berhasil dikirim. Silakan tunggu persetujuan admin.');
}
}