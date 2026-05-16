@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto w-full animate-fade-in-up">
    <div class="glass-panel p-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-white">Edit Kategori</h2>
            <p class="text-sm text-slate-400">Ubah nama kategori yang sudah ada.</p>
        </div>

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="input-glass w-full rounded-lg px-4 py-3 placeholder-slate-500 transition-all focus:ring-0" required autofocus>
                @error('name')
                    <p class="text-rose-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-white/10">
                <a href="{{ route('categories.index') }}" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition-colors">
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
