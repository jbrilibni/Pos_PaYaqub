<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();

        $salesToday = Transaction::whereDate('created_at', $today)->sum('total_amount');
        $salesWeek = Transaction::where('created_at', '>=', $startOfWeek)->sum('total_amount');
        $salesMonth = Transaction::where('created_at', '>=', $startOfMonth)->sum('total_amount');

        $transactionsToday = Transaction::whereDate('created_at', $today)->count();
        $totalProducts = Product::count();
        $lowStock = Product::where('stock', '<=', 5)->count();

        // Produk terlaris
        $topProducts = DB::table('transaction_items')
            ->select('product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Penjualan 7 hari terakhir
        $salesChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesChart[] = [
                'date' => $date->format('d/m'),
                'total' => Transaction::whereDate('created_at', $date)->sum('total_amount'),
            ];
        }

        // Transaksi terbaru
        $recentTransactions = Transaction::with('user')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'salesToday', 'salesWeek', 'salesMonth',
            'transactionsToday', 'totalProducts', 'lowStock',
            'topProducts', 'salesChart', 'recentTransactions'
        ));
    }
}
