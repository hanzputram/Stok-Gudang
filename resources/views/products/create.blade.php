@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang Baru')
@section('page-subtitle', 'Masukkan barang baru beserta informasi stok awal dan lokasinya')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border border-surface-300/50 p-6 shadow-card" x-data="imagePreview">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Column 1: Image Upload with Preview --}}
                <div class="md:col-span-1 space-y-3">
                    <span class="form-label">Gambar Produk</span>
                    
                    <div class="relative aspect-square border-2 border-dashed border-surface-300 rounded-xl overflow-hidden flex flex-col items-center justify-center bg-surface-50 group hover:border-accent-500 transition-colors">
                        {{-- Underlay template when no image --}}
                        <div x-show="!imageUrl" class="text-center p-4">
                            <svg class="w-12 h-12 mx-auto text-surface-400 group-hover:text-accent-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-xs text-surface-500 mt-2 font-medium">Klik untuk upload foto barang</p>
                            <p class="text-[10px] text-surface-400 mt-1">PNG, JPG, WEBP maks 2MB</p>
                        </div>

                        {{-- Image preview --}}
                        <template x-if="imageUrl">
                            <img :src="imageUrl" class="w-full h-full object-cover">
                        </template>

                        {{-- File Input --}}
                        <input type="file" name="image" id="image" class="absolute inset-0 opacity-0 cursor-pointer" 
                               x-ref="fileInput" @change="handleFileSelect">

                        {{-- Floating remove button --}}
                        <button type="button" x-show="imageUrl" @click.stop="removeImage" 
                                class="absolute top-2 right-2 bg-red-500 text-white rounded-lg p-1.5 shadow-md hover:bg-red-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                    @error('image')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Column 2 & 3: Product Info --}}
                <div class="md:col-span-2 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="sku" class="form-label">Kode / SKU Barang</label>
                            <input type="text" name="sku" id="sku" value="{{ old('sku') }}" required
                                   placeholder="Contoh: ELK-001" class="form-input">
                            @error('sku')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name" class="form-label">Nama Barang</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   placeholder="Contoh: Laptop Asus ROG" class="form-input">
                            @error('name')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="category_id" class="form-label">Kategori</label>
                            <select name="category_id" id="category_id" required class="form-select">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location" class="form-label">Lokasi Penyimpanan di Gudang</label>
                            <input type="text" name="location" id="location" value="{{ old('location') }}"
                                   placeholder="Contoh: Rak A-02, Sektor 3" class="form-input">
                            @error('location')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="stock" class="form-label">Stok Awal</label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" required min="0"
                                   class="form-input">
                            @error('stock')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="min_stock" class="form-label">Batas Minimun Stok</label>
                            <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', 5) }}" required min="0"
                                   class="form-input">
                            @error('min_stock')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="price" class="form-label">Harga Barang (Opsional)</label>
                            <input type="number" name="price" id="price" value="{{ old('price') }}" min="0" step="any"
                                   placeholder="Rp" class="form-input">
                            @error('price')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="form-label">Deskripsi Lengkap</label>
                        <textarea name="description" id="description" rows="5" 
                                  placeholder="Spesifikasi teknis, fungsi, atau keterangan lainnya tentang barang ini..." class="form-textarea">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-surface-100 pt-5">
                <a href="{{ route('products.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>
@endsection
