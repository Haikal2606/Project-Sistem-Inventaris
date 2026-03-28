<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default periode: 30 hari terakhir jika tidak ada filter
        $start = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->subDays(30);
        $end = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();

        // 1. Data Grafik (7 hari terakhir dari periode akhir)
        $chartData = Borrowing::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // 2. Barang Paling Sering Dipinjam
        $topItems = Item::withCount(['borrowings' => function($q) use ($start, $end) {
                $q->whereBetween('created_at', [$start, $end]);
            }])
            ->orderBy('borrowings_count', 'desc')
            ->take(5)
            ->get();

        // 3. Detail Rekapitulasi (Berdasarkan Bulan)
        $monthlyRecap = Borrowing::select(
                DB::raw("DATE_FORMAT(created_at, '%M %Y') as month"),
                DB::raw("count(*) as total"),
                DB::raw("sum(case when status = 'returned' then 1 else 0 end) as returned"),
                DB::raw("sum(case when status = 'approved' and borrow_date < NOW() then 1 else 0 end) as pending") // Anggap terlambat jika masih approved
            )
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('month')
            ->get();

        return view('admin.reports', compact('chartData', 'topItems', 'monthlyRecap', 'start', 'end'));
    }
}
