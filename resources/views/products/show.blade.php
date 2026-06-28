@extends('layouts.app')

@section('title', $product->name)
@section('page-title', 'Detail Produk')
@section('page-subtitle', 'Informasi terperinci produk, sisa stok, lokasi penyimpanan, dan riwayat mutasi')

@section('content')
<div class="space-y-6" x-data="{ updateStockOpen: false }">

    {{-- Action & Navigation Header --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('products.index') }}" class="btn-secondary py-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar
        </a>

        <div class="flex gap-2">
            <a href="{{ route('products.edit', $product) }}" class="btn-secondary py-2">
                <svg class="w-4 h-4 text-surface-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
                Edit
            </a>
            <button @click="$dispatch('open-delete-modal', { action: '{{ route('products.destroy', $product) }}', name: '{{ $product->name }}' })"
                    class="btn-danger py-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus
            </button>
        </div>
    </div>

    {{-- Product Info Card --}}
    <div class="bg-white rounded-xl border border-surface-300/50 shadow-card overflow-hidden grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
        {{-- Left Column: Large Image --}}
        <div class="md:col-span-1">
            <div class="aspect-square rounded-xl bg-surface-50 border border-surface-200 overflow-hidden flex items-center justify-center relative">
                @if($product->image)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-surface-400">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs text-surface-400 mt-2 font-medium">Gambar tidak tersedia</p>
                    </div>
                @endif

                @if($product->is_low_stock)
                    <span class="absolute top-3 left-3 badge badge-red animate-pulse-soft">
                        Stok Rendah
                    </span>
                @endif
            </div>
        </div>

        {{-- Center & Right Column: Details --}}
        <div class="md:col-span-2 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge {{ $product->category->badge_class }}">
                        {{ $product->category->name }}
                    </span>
                    <span class="text-xs text-surface-400 font-mono font-bold tracking-wider">
                        SKU: {{ $product->sku }}
                    </span>
                </div>

                <div>
                    <h1 class="text-2xl font-bold text-surface-800 leading-tight font-heading">{{ $product->name }}</h1>
                    <p class="text-sm text-surface-500 font-semibold mt-1">Ditambahkan: {{ $product->created_at->format('d M Y - H:i') }}</p>
                </div>

                {{-- Key Stats Block --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-surface-50 p-4 rounded-xl border border-surface-200">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-surface-400 tracking-wider">Stok Saat Ini</span>
                        <p class="text-xl font-extrabold mt-0.5 {{ $product->stock == 0 ? 'text-red-500' : ($product->is_low_stock ? 'text-amber-500' : 'text-surface-800') }}">
                            {{ $product->stock }}
                        </p>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-surface-400 tracking-wider">Batas Minimum</span>
                        <p class="text-xl font-bold mt-0.5 text-surface-800">{{ $product->min_stock }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-surface-400 tracking-wider">Harga Satuan</span>
                        <p class="text-lg font-bold mt-0.5 text-surface-800">{{ $product->formatted_price }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-surface-400 tracking-wider">Lokasi Rak</span>
                        <p class="text-base font-bold mt-1 text-surface-700 truncate" title="{{ $product->location }}">
                            {{ $product->location ?: '-' }}
                        </p>
                    </div>
                </div>

                <div class="pt-2">
                    <h4 class="font-heading font-bold text-sm text-surface-700 mb-1">Deskripsi Lengkap</h4>
                    <p class="text-sm text-surface-600 leading-relaxed bg-surface-50/50 p-3 rounded-lg border border-surface-200/50 whitespace-pre-line">
                        {{ $product->description ?: 'Tidak ada deskripsi barang.' }}
                    </p>
                </div>
            </div>

            {{-- Action Stock Trigger --}}
            <div class="pt-4 border-t border-surface-100 flex justify-end">
                <button @click="updateStockOpen = true" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    Update Mutasi Stok
                </button>
            </div>
        </div>
    </div>

    {{-- Stock Movements History --}}
    <div class="bg-white rounded-xl border border-surface-300/50 p-6 shadow-card">
        <h3 class="font-heading font-bold text-base text-surface-800 mb-4">Riwayat Mutasi Barang</h3>

        @if($product->stockMovements->isEmpty())
            <div class="text-center py-8 text-surface-400">
                <svg class="w-12 h-12 mx-auto mb-2 text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm">Belum ada catatan mutasi stok untuk barang ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-surface-200">
                            <th class="py-2.5 text-left text-xs font-semibold text-surface-500 uppercase tracking-wider">Tanggal & Waktu</th>
                            <th class="py-2.5 text-left text-xs font-semibold text-surface-500 uppercase tracking-wider">Petugas</th>
                            <th class="py-2.5 text-left text-xs font-semibold text-surface-500 uppercase tracking-wider">Jenis Aktivitas</th>
                            <th class="py-2.5 text-right text-xs font-semibold text-surface-500 uppercase tracking-wider">Stok Awal</th>
                            <th class="py-2.5 text-right text-xs font-semibold text-surface-500 uppercase tracking-wider">Perubahan</th>
                            <th class="py-2.5 text-right text-xs font-semibold text-surface-500 uppercase tracking-wider">Stok Akhir</th>
                            <th class="py-2.5 text-left text-xs font-semibold text-surface-500 uppercase tracking-wider pl-6">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @foreach($product->stockMovements as $mov)
                            <tr class="hover:bg-surface-50/50 transition-colors">
                                <td class="py-3 text-sm text-surface-600 font-medium">
                                    {{ $mov->created_at->format('d M Y - H:i') }}
                                </td>
                                <td class="py-3 text-sm text-surface-700 font-semibold">
                                    {{ $mov->user->name }}
                                </td>
                                <td class="py-3">
                                    <span class="badge {{ $mov->type_badge_class }} text-[10px] py-0.5 px-2">
                                        {{ $mov->type_label }}
                                    </span>
                                </td>
                                <td class="py-3 text-right text-sm text-surface-650">
                                    {{ $mov->stock_before }}
                                </td>
                                <td class="py-3 text-right">
                                    <span class="text-sm font-extrabold {{ $mov->type === 'in' ? 'text-emerald-500' : ($mov->type === 'out' ? 'text-red-500' : 'text-amber-500') }}">
                                        {{ $mov->type === 'in' ? '+' : ($mov->type === 'out' ? '-' : '') }}{{ $mov->quantity }}
                                    </span>
                                </td>
                                <td class="py-3 text-right text-sm font-bold text-surface-800">
                                    {{ $mov->stock_after }}
                                </td>
                                <td class="py-3 text-sm text-surface-500 pl-6 italic">
                                    {{ $mov->note ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Update Stock Modal --}}
    <div x-show="updateStockOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
        {{-- Modal backdrop --}}
        <div x-show="updateStockOpen" x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             @click="updateStockOpen = false"
             class="absolute inset-0 bg-black/50"></div>

        {{-- Modal Dialog --}}
        <div x-show="updateStockOpen" x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-white rounded-2xl shadow-dropdown p-6 w-full max-w-md">
            
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-surface-100">
                <h3 class="font-heading font-bold text-lg text-surface-800">Update Mutasi Stok</h3>
                <button @click="updateStockOpen = false" class="text-surface-400 hover:text-surface-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('products.updateStock', $product) }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="type" class="form-label">Jenis Transaksi</label>
                    <select name="type" id="type" required class="form-select">
                        <option value="in">Barang Masuk (+)</option>
                        <option value="out">Barang Keluar (-)</option>
                        <option value="adjustment">Penyesuaian (Atur Stok Baru)</option>
                    </select>
                </div>

                <div>
                    <label for="quantity" class="form-label">Jumlah / Nilai Stok Baru</label>
                    <input type="number" name="quantity" id="quantity" required min="1"
                           placeholder="Contoh: 10" class="form-input">
                    <p class="text-[10px] text-surface-400 mt-1">Jika memilih Penyesuaian, masukkan total stok akhir yang benar di rak.</p>
                </div>

                <div>
                    <label for="note" class="form-label">Catatan Mutasi (Opsional)</label>
                    <textarea name="note" id="note" rows="3" 
                              placeholder="Keterangan transaksi, contoh: Restock supplier, barang rusak, pesanan keluar, dll..." class="form-textarea"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-surface-100">
                    <button type="button" @click="updateStockOpen = false" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Update Stok</button>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        window.addEventListener('open-delete-modal', (e) => {
            const confirmData = Alpine.data('confirmDelete')();
            const modalEl = document.querySelector('[x-data="confirmDelete"]');
            if (modalEl && modalEl.__x) {
                modalEl.__x.$data.openModal(e.detail.action, e.detail.name);
            }
        });
    });
</script>
@endpush
@endsection
