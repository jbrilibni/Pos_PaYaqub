@extends('layouts.app')

@section('content')
<div class="glass-panel p-6 animate-fade-in-up">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white">Riwayat Transaksi</h2>
        <p class="text-sm text-slate-400">Pantau aktivitas penjualan dan rekam jejak pendapatan.</p>
    </div>

    <!-- Filter -->
    <form class="mb-6 bg-white/5 p-4 rounded-xl border border-white/10" method="GET" action="{{ route('transactions.index') }}">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="text-xs text-slate-400 mb-1 block">Nomor Invoice</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: INV-20240101-0001" class="input-glass w-full rounded-lg px-4 py-2 text-sm focus:ring-0">
            </div>
            <div>
                <label class="text-xs text-slate-400 mb-1 block">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="input-glass w-full rounded-lg px-4 py-2 text-sm focus:ring-0 [color-scheme:dark]">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="text-xs text-slate-400 mb-1 block">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="input-glass w-full rounded-lg px-4 py-2 text-sm focus:ring-0 [color-scheme:dark]">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm transition-colors mb-px h-[38px] flex items-center justify-center">
                    Cari
                </button>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="bg-white/5 text-xs uppercase text-slate-400 border-y border-white/10">
                <tr>
                    <th scope="col" class="px-6 py-3 rounded-tl-lg">Invoice</th>
                    <th scope="col" class="px-6 py-3">Waktu</th>
                    <th scope="col" class="px-6 py-3">Kasir</th>
                    <th scope="col" class="px-6 py-3">Total Belanja</th>
                    <th scope="col" class="px-6 py-3 text-right rounded-tr-lg">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10 border-b border-white/10">
                @forelse ($transactions as $transaction)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="px-6 py-4">
                        <span class="font-mono font-bold text-blue-400">{{ $transaction->invoice_number }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-white">{{ $transaction->created_at->format('d M Y') }}</p>
                        <p class="text-xs text-slate-400">{{ $transaction->created_at->format('H:i:s') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-white border border-white/10">
                                {{ substr($transaction->user->name ?? '?', 0, 1) }}
                            </div>
                            <span>{{ $transaction->user->name ?? 'Kasir Dihapus' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-2 py-1 rounded">
                            Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('transactions.show', $transaction) }}" class="inline-flex items-center gap-1 text-xs font-medium bg-blue-500/20 text-blue-400 px-3 py-1.5 rounded-lg hover:bg-blue-500/30 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                        Tidak ada transaksi ditemukan pada periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
