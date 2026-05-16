@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto w-full animate-fade-in-up">
    <!-- Header/Back -->
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('transactions.index') }}" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-white">Detail Transaksi</h2>
            <p class="text-sm text-slate-400">Menampilkan rincian pembelian dari invoice terpilih.</p>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="glass-panel p-4 flex gap-4 items-center rounded-xl border-l-4 border-blue-500">
            <div class="w-10 h-10 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-xs text-slate-400 mb-0.5">Nomor Invoice</p>
                <p class="font-mono font-bold text-white text-sm">{{ $transaction->invoice_number }}</p>
            </div>
        </div>

        <div class="glass-panel p-4 flex gap-4 items-center rounded-xl border-l-4 border-purple-500">
            <div class="w-10 h-10 rounded-lg bg-purple-500/20 text-purple-400 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs text-slate-400 mb-0.5">Waktu Transaksi</p>
                <p class="font-bold text-white text-sm">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <div class="glass-panel p-4 flex gap-4 items-center rounded-xl border-l-4 border-emerald-500">
            <div class="w-10 h-10 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <div>
                <p class="text-xs text-slate-400 mb-0.5">Kasir Pelayan</p>
                <p class="font-bold text-white text-sm">{{ $transaction->user->name ?? 'Sistem' }}</p>
            </div>
        </div>
    </div>

    <!-- Items Detail -->
    <div class="glass-panel overflow-hidden">
        <div class="p-4 border-b border-white/10 bg-black/20">
            <h3 class="font-bold text-white">Rincian Belanja</h3>
        </div>
        
        <div class="p-0 sm:p-4">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-white/5 text-xs uppercase text-slate-400 hidden sm:table-header-group">
                    <tr>
                        <th class="px-4 py-3 rounded-tl-lg">Produk</th>
                        <th class="px-4 py-3">Harga Satuan</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-right rounded-tr-lg">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($transaction->items as $item)
                        <tr class="flex flex-col sm:table-row py-3 sm:py-0 px-4 sm:px-0 hover:bg-white/5 transition-colors">
                            <td class="py-2 sm:py-4 sm:px-4">
                                <span class="font-bold text-white block">{{ $item->product_name }}</span>
                            </td>
                            <td class="py-1 sm:py-4 sm:px-4">
                                <span class="sm:hidden text-xs text-slate-500">Harga: </span>
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="py-1 sm:py-4 sm:px-4 sm:text-center text-slate-400">
                                <span class="sm:hidden text-xs text-slate-500">Jumlah: </span>
                                x{{ $item->quantity }}
                            </td>
                            <td class="py-2 sm:py-4 sm:px-4 text-emerald-400 font-bold sm:text-right mt-2 sm:mt-0 border-t border-white/5 sm:border-0">
                                <span class="sm:hidden text-xs text-slate-500 font-normal mr-2">Subtotal:</span>
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Payment Summary -->
        <div class="border-t border-white/10 bg-slate-900/50 p-6 flex flex-col sm:items-end w-full">
            <div class="w-full sm:w-64 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Total Belanja</span>
                    <span class="text-white font-bold">Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Tunai (Dibayar)</span>
                    <span class="text-white font-bold">Rp{{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm border-t border-white/10 pt-3">
                    <span class="text-slate-400">Kembalian</span>
                    <span class="text-emerald-400 font-bold">Rp{{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                </div>
            </div>
            
            <button onclick="window.print()" class="mt-6 w-full sm:w-auto bg-white/10 hover:bg-white/20 text-white font-medium px-4 py-2 rounded-lg flex justify-center items-center gap-2 transition-colors border border-white/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Bukti Transaksi
            </button>
        </div>
    </div>
</div>

<style>
    @media print {
        @page { margin: 0.5cm; }
        body * { visibility: hidden; }
        .max-w-4xl, .max-w-4xl * { visibility: visible; }
        .max-w-4xl { position: absolute; left: 0; top: 0; width: 100%; border: none !important; box-shadow: none !important; background: white !important;}
        .glass-panel { background: white !important; border: 1px solid #ddd !important; }
        .text-white { color: black !important; }
        .text-slate-300, .text-slate-400 { color: #555 !important; }
        .bg-white\/5 { background: #f9f9f9 !important; border-color: #ddd !important; }
        .border-white\/10 { border-color: #ddd !important; }
        .bg-slate-900\/50 { background: #f0f0f0 !important; }
        button, a { display: none !important; }
    }
</style>
@endsection
