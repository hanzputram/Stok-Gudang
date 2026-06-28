@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori Baru')
@section('page-subtitle', 'Buat klasifikasi kategori barang baru di sistem gudang')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-surface-300/50 p-6 shadow-card">
        <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="form-label">Nama Kategori</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Elektronik, Bahan Baku, Alat Tulis" class="form-input">
                @error('name')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="color" class="form-label">Warna Representasi Badge</label>
                <select name="color" id="color" required class="form-select">
                    <option value="blue" {{ old('color') == 'blue' ? 'selected' : '' }}>Biru (Elektronik / Umum)</option>
                    <option value="green" {{ old('color') == 'green' ? 'selected' : '' }}>Hijau (Bahan Baku / Segar)</option>
                    <option value="yellow" {{ old('color') == 'yellow' ? 'selected' : '' }}>Kuning (Peralatan / Aset)</option>
                    <option value="red" {{ old('color') == 'red' ? 'selected' : '' }}>Merah (Hazardous / Peringatan)</option>
                    <option value="purple" {{ old('color') == 'purple' ? 'selected' : '' }}>Ungu (Lainnya)</option>
                    <option value="gray" {{ old('color') == 'gray' ? 'selected' : '' }}>Abu-abu (Bekas / Arsip)</option>
                </select>
                @error('color')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi Lengkap (Opsional)</label>
                <textarea name="description" id="description" rows="4" 
                          placeholder="Jelaskan jenis barang apa saja yang masuk ke dalam kategori ini..." class="form-textarea">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-surface-100 pt-5">
                <a href="{{ route('categories.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
