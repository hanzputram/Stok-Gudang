@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('page-title', 'Daftar Barang')
@section('page-subtitle', 'Lihat, cari, dan kelola semua inventaris barang Anda')

@section('content')
<div class="space-y-6">

    {{-- Filter, Search, and Display Settings --}}
    <div class="bg-white p-5 rounded-xl border border-surface-300/50 shadow-card space-y-4">
        <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Keep view mode --}}
            <input type="hidden" name="view" value="{{ request('view', 'grid') }}">

            {{-- Search Input (Mobile & Desktop) --}}
            <div>
                <label for="search" class="form-label">Pencarian</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           placeholder="Cari SKU, nama, lokasi..." class="form-input pl-10">
                </div>
            </div>

            {{-- Category Filter --}}
            <div>
                <label for="category" class="form-label">Kategori</label>
                <select name="category" id="category" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Stock Status Filter --}}
            <div>
                <label for="stock_status" class="form-label">Status Stok</label>
                <select name="stock_status" id="stock_status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Tersedia (Normal)</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Hampir Habis (Stok Rendah)</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Habis (Nol)</option>
                </select>
            </div>

            {{-- Sorting --}}
            <div>
                <label for="sort" class="form-label">Urutan</label>
                <div class="flex gap-2">
                    <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                        <option value="name" {{ request('sort', 'name') == 'name' ? 'selected' : '' }}>Nama Barang</option>
                        <option value="sku" {{ request('sort') == 'sku' ? 'selected' : '' }}>Kode/SKU</option>
                        <option value="stock" {{ request('sort') == 'stock' ? 'selected' : '' }}>Stok</option>
                        <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Harga</option>
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Tanggal Ditambahkan</option>
                    </select>
                    <select name="dir" class="form-select w-24 shrink-0" onchange="this.form.submit()">
                        <option value="asc" {{ request('dir', 'asc') == 'asc' ? 'selected' : '' }}>↑ Asc</option>
                        <option value="desc" {{ request('dir') == 'desc' ? 'selected' : '' }}>↓ Desc</option>
                    </select>
                </div>
            </div>
        </form>

        {{-- Toggle Views & Action Buttons --}}
        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-surface-100 pt-4">
            <div class="flex items-center gap-2">
                {{-- Grid view --}}
                <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" 
                   class="p-2 rounded-lg border {{ $viewMode === 'grid' ? 'bg-accent-50 text-accent-600 border-accent-200' : 'bg-white text-surface-500 border-surface-200' }} hover:text-accent-500 transition-colors"
                   title="Tampilan Grid">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </a>
                {{-- List view --}}
                <a href="{{ request()->fullUrlWithQuery(['view' => 'list']) }}" 
                   class="p-2 rounded-lg border {{ $viewMode === 'list' ? 'bg-accent-50 text-accent-600 border-accent-200' : 'bg-white text-surface-500 border-surface-200' }} hover:text-accent-500 transition-colors"
                   title="Tampilan Tabel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </a>
            </div>

            <div class="flex items-center gap-3">
                <!-- Hidden Import Form -->
                <form id="importForm" action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data" class="hidden">
                    @csrf
                    <input type="file" name="excel_file" id="excel_file" accept=".xlsx,.xls,.csv" onchange="document.getElementById('importForm').submit()">
                </form>

                <button type="button" onclick="document.getElementById('excel_file').click()" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Import Excel
                </button>

                <a href="{{ route('products.export', request()->only(['category'])) }}" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('products.create') }}" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Barang
                </a>
            </div>
        </div>
    </div>

    {{-- Product Data --}}
    @if($products->isEmpty())
        <div class="bg-white rounded-xl border border-surface-300/50 p-12 text-center text-surface-500 shadow-card">
            <svg class="w-16 h-16 mx-auto mb-4 text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <h3 class="font-heading font-bold text-lg text-surface-800">Barang Tidak Ditemukan</h3>
            <p class="text-sm mt-1">Coba gunakan filter atau kata kunci pencarian yang lain.</p>
        </div>
    @else
        @if($viewMode === 'grid')
            {{-- Grid Layout --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="product-card" onclick="window.location='{{ route('products.show', $product) }}'">
                        {{-- Image --}}
                        <div class="aspect-square bg-surface-100 relative overflow-hidden group border-b border-surface-200">
                            @if($product->image)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-surface-400">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif

                            {{-- Low stock warning badge over image --}}
                            @if($product->is_low_stock)
                                <span class="absolute top-2 left-2 badge badge-red shadow-sm animate-pulse-soft">
                                    Stok Rendah
                                </span>
                            @endif
                        </div>

                        {{-- Details --}}
                        <div class="p-5 space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="badge {{ $product->category->badge_class }} text-[10px]">
                                    {{ $product->category->name }}
                                </span>
                                @if($product->status === 'draft')
                                    <span class="badge badge-gray text-[10px]">Draft</span>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-heading font-bold text-base text-surface-800 line-clamp-1 hover:text-accent-500 transition-colors" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h4>
                                <p class="text-xs text-surface-400 font-semibold tracking-wider">{{ $product->sku }}</p>
                            </div>
                            <div class="flex justify-between items-end pt-2 border-t border-surface-100">
                                <div>
                                    <p class="text-[10px] text-surface-400 uppercase font-bold tracking-wider">Harga</p>
                                    <p class="text-sm font-bold text-surface-800">{{ $product->formatted_price }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] text-surface-400 uppercase font-bold tracking-wider">Sisa Stok</p>
                                    <p class="text-base font-extrabold {{ $product->stock == 0 ? 'text-red-500' : ($product->is_low_stock ? 'text-amber-500' : 'text-surface-850') }}">
                                        {{ $product->stock }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- List Layout (Table) --}}
            <div class="bg-white rounded-xl border border-surface-300/50 shadow-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-surface-200">
                                <th class="px-6 py-4 table-header">SKU / Nama Produk</th>
                                <th class="px-6 py-4 table-header">Kategori</th>
                                <th class="px-6 py-4 table-header">Harga</th>
                                <th class="px-6 py-4 table-header text-center">Stok</th>
                                <th class="px-6 py-4 table-header">Lokasi</th>
                                <th class="px-6 py-4 table-header text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-100">
                            @foreach($products as $product)
                                <tr class="hover:bg-surface-50 transition-colors">
                                    <td class="px-6 py-4 table-cell">
                                        <div class="flex items-center gap-3">
                                            @if($product->image)
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded-lg border border-surface-200 shrink-0">
                                            @else
                                                <div class="w-10 h-10 bg-surface-100 rounded-lg flex items-center justify-center border border-surface-200 shrink-0 text-surface-400">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('products.show', $product) }}" class="font-bold text-surface-800 hover:text-accent-500 block truncate">{{ $product->name }}</a>
                                                <span class="text-xs text-surface-400 font-mono">{{ $product->sku }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 table-cell">
                                        <div class="flex flex-col gap-1">
                                            <span class="badge {{ $product->category->badge_class }} self-start">
                                                {{ $product->category->name }}
                                            </span>
                                            @if($product->status === 'draft')
                                                <span class="badge badge-gray text-[10px] self-start">Draft</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 table-cell font-semibold">
                                        {{ $product->formatted_price }}
                                    </td>
                                    <td class="px-6 py-4 table-cell text-center">
                                        <span class="font-bold text-base {{ $product->stock == 0 ? 'text-red-500' : ($product->is_low_stock ? 'text-amber-500' : 'text-surface-700') }}">
                                            {{ $product->stock }}
                                        </span>
                                        @if($product->is_low_stock)
                                            <div class="text-[10px] text-red-500 font-semibold leading-none">Min. {{ $product->min_stock }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 table-cell font-medium">
                                        {{ $product->location ?: '-' }}
                                    </td>
                                    <td class="px-6 py-4 table-cell text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('products.show', $product) }}" class="btn-ghost p-1.5 text-surface-400 hover:text-accent-500 rounded-lg" title="Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('products.edit', $product) }}" class="btn-ghost p-1.5 text-surface-400 hover:text-accent-500 rounded-lg" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection
