<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index() {
        $pending = Borrowing::with(['user', 'item'])->where('status', 'pending')->latest()->get();
        $approved = Borrowing::with(['user', 'item'])->where('status', 'approved')->latest()->get();
        return view('admin.borrowings', compact('pending', 'approved'));
    }

    public function updateStatus(Request $request, Borrowing $borrowing, $status) {
        if ($status == 'approved') {
            // Cek stok barang
            if ($borrowing->item->stock < $borrowing->amount) {
                return back()->with('error', 'Stok barang tidak mencukupi!');
            }
            // Kurangi stok barang
            $borrowing->item->decrement('stock', $borrowing->amount);
            $borrowing->update(['status' => 'approved', 'borrow_date' => now()]);
        } 
        elseif ($status == 'returned') {
            // Tambahkan kembali stok barang
            $borrowing->item->increment('stock', $borrowing->amount);
            $borrowing->update(['status' => 'returned', 'return_date' => now()]);
        }
        elseif ($status == 'rejected') {
            $borrowing->update(['status' => 'rejected']);
        }

        return back()->with('success', 'Status peminjaman diperbarui!');
    }
}
