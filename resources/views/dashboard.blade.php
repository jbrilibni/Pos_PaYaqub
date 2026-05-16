@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Dashboard Overview</h2>
            <p class="text-slate-400 mt-1">Selamat datang kembali, pantau performa tokomu hari ini.</p>
        </div>
        <div class="text-right hidden sm:block">
            <p class="text-sm text-slate-400">Tanggal Hari Ini</p>
            <p class="text-lg font-semibold text-white">{{ date('d M Y') }}</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat Card 1 -->
        <div class="glass-panel p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-slate-400 text-sm font-medium">Penjualan Hari Ini</p>
                    <h3 class="text-2xl font-bold text-white mt-1">Rp {{ number_format($salesToday, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 bg-blue-500/20 rounded-xl text-blue-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-slate-400">
                <span class="text-emerald-400">↑ {{ $transactionsToday }}</span> transaksi
            </p>
        </div>

        <!-- Stat Card 2 -->
        <div class="glass-panel p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-slate-400 text-sm font-medium">Penjualan Minggu Ini</p>
                    <h3 class="text-2xl font-bold text-white mt-1">Rp {{ number_format($salesWeek, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 bg-purple-500/20 rounded-xl text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="glass-panel p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-slate-400 text-sm font-medium">Total Produk</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ $totalProducts }}</h3>
                </div>
                <div class="p-3 bg-emerald-500/20 rounded-xl text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="glass-panel p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-rose-500/10 rounded-full blur-2xl group-hover:bg-rose-500/20 transition-all"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-slate-400 text-sm font-medium">Stok Menipis</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ $lowStock }}</h3>
                </div>
                <div class="p-3 bg-rose-500/20 rounded-xl text-rose-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
            @if($lowStock > 0)
            <p class="text-xs text-rose-400">Periksa inventaris segera!</p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chart Section -->
        <div class="lg:col-span-2 glass-panel p-6">
            <h3 class="text-lg font-bold text-white mb-6">Grafik Penjualan 7 Hari Terakhir</h3>
            <div class="h-64 flex items-end justify-between gap-2">
                @php 
                    $max = collect($salesChart)->max('total');
                    $max = $max == 0 ? 1 : $max; // Prevent division by zero
                @endphp
                @foreach(array_reverse($salesChart) as $chart)
                    @php 
                        $height = ($chart['total'] / $max) * 100;
                        $height = $height < 5 ? 5 : $height;
                    @endphp
                    <div class="flex flex-col items-center flex-1 group">
                        <div class="w-full relative flex justify-center items-end h-48 rounded-t-lg hover:bg-white/5 transition-colors pb-2">
                            <!-- Tooltip -->
                            <div class="absolute -top-10 bg-slate-800 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10 shadow-lg border border-slate-700">
                                Rp {{ number_format($chart['total'], 0, ',', '.') }}
                            </div>
                            <!-- Bar -->
                            <div class="w-full max-w-[40px] bg-gradient-to-t from-blue-600 to-blue-400 rounded-t-md transition-all duration-500 hover:from-blue-500 hover:to-indigo-400" style="height: {{ $height }}%"></div>
                        </div>
                        <span class="text-xs text-slate-400 mt-2">{{ $chart['date'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Top Products -->
        <div class="glass-panel p-6">
            <h3 class="text-lg font-bold text-white mb-6">Produk Terlaris</h3>
            <div class="space-y-4">
                @forelse($topProducts as $index => $product)
                <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center font-bold text-blue-400">
                        #{{ $index + 1 }}
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-sm font-medium text-white truncate">{{ $product->product_name }}</p>
                        <p class="text-xs text-slate-400">{{ $product->total_sold }} terjual</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-emerald-400">Rp{{ number_format($product->total_revenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-500">
                    Belum ada data penjualan
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .animate-fade-in { animation: fadeIn 0.5s ease-out; }
    .animate-fade-in-up { animation: fadeInUp 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection
