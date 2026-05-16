@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto w-full animate-fade-in-up">
    <div class="glass-panel p-8">
        <div class="mb-8 border-b border-white/10 pb-4">
            <h2 class="text-2xl font-bold text-white">Edit Produk</h2>
            <p class="text-sm text-slate-400">Ubah detail produk jualan Anda.</p>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kolom Kiri -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="input-glass w-full rounded-lg px-4 py-3 placeholder-slate-500 transition-all focus:ring-0" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">SKU (Kode Produk)</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="input-glass w-full rounded-lg px-4 py-3 placeholder-slate-500 transition-all focus:ring-0" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Kategori</label>
                        <select name="category_id" class="input-glass w-full rounded-lg px-4 py-3 bg-[rgba(15,23,42,0.9)] transition-all focus:ring-0" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Harga Jual (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', (int)$product->price) }}" min="0" step="100" class="input-glass w-full rounded-lg px-4 py-3 placeholder-slate-500 transition-all focus:ring-0" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Sisa Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="input-glass w-full rounded-lg px-4 py-3 placeholder-slate-500 transition-all focus:ring-0" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Gambar Produk (Biarkan kosong jika tidak diubah)</label>
                        @if($product->image)
                            <div class="mb-3 flex items-center gap-3">
                                <img src="{{ Storage::url($product->image) }}" class="w-16 h-16 object-cover rounded-lg border border-white/10">
                                <span class="text-xs text-slate-400">Gambar saat ini</span>
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="input-glass w-full rounded-lg px-4 py-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500/20 file:text-blue-400 hover:file:bg-blue-500/30 transition-all">
                    </div>
                </div>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mt-6 bg-rose-500/20 text-rose-400 p-4 rounded-lg text-sm border border-rose-500/30">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-white/10">
                <a href="{{ route('products.index') }}" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-sm font-medium">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
