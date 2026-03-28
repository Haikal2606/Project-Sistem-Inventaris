<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Item; 
use App\Models\Borrowing; 

class AuthController
{
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        $user = Auth::user();

        // Pengecekan Role untuk menentukan halaman tujuan
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } 
        
        // Jika bukan admin (berarti user biasa)
        return redirect()->route('user.catalog');
    }

    return back()->withErrors(['email' => 'Email atau Password salah.']);
}

public function register(Request $request)
{
    // 1. Validasi Input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
    ]);

    // 2. Simpan ke Database
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password), // Enkripsi password
    ]);


    // 4. Arahkan ke Dashboard/Catalog
    return redirect()->route('user.catalog')->with('success', 'Akun berhasil dibuat!');
}

// app/Http/Controllers/AuthController.php

public function adminDashboard()
{
    // Mengambil data real dari database
    $totalBarang = \App\Models\Item::count();
    $menungguApproval = \App\Models\Borrowing::where('status', 'pending')->count();
    $sedangDipinjam = \App\Models\Borrowing::where('status', 'approved')->count();
    
    // Ambil pengajuan terbaru dengan relasi user dan item
    $pengajuanTerbaru = \App\Models\Borrowing::with(['user', 'item'])
                        ->where('status', 'pending')
                        ->latest()
                        ->take(5)
                        ->get();

    return view('admin.dashboard', compact(
        'totalBarang', 
        'menungguApproval', 
        'sedangDipinjam', 
        'pengajuanTerbaru'
    ));
}

public function logout(Request $request)
{
    Auth::logout(); // Mengeluarkan user

    $request->session()->invalidate(); // Menghapus session
    $request->session()->regenerateToken(); // Menghapus token CSRF baru

    return redirect('/login'); // Kembali ke halaman login
}
}
