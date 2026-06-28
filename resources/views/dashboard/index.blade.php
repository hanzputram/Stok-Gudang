@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Utama')
@section('page-subtitle', 'Ringkasan dan aktivitas pergudangan Anda saat ini')

@section('content')
<div class="space-y-6">

    {{-- Cards Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Card 1: Total Barang --}}
        <div class="stat-card flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-surface-500 font-heading">Total Item Barang</p>
                <h3 class="text-3xl font-bold text-surface-800 mt-1">{{ $totalProducts }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>

        {{-- Card 2: Kategori --}}
        <div class="stat-card flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-surface-500 font-heading">Kategori</p>
                <h3 class="text-3xl font-bold text-surface-800 mt-1">{{ $totalCategories }}</h3>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
        </div>

        {{-- Card 3: Stok Rendah --}}
        <div class="stat-card flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-surface-500 font-heading">Stok Hampir Habis</p>
                <h3 class="text-3xl font-bold text-surface-800 mt-1">{{ $lowStockProducts }}</h3>
            </div>
            <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
        </div>

        {{-- Card 4: Total Nilai Aset --}}
        <div class="stat-card flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-surface-500 font-heading">Total Nilai Aset</p>
                <h3 class="text-2xl font-bold text-surface-800 mt-1.5">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1M10 11h4"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Main Sections --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Low Stock Items List --}}
        <div class="bg-white rounded-xl border border-surface-300/50 p-6 lg:col-span-1">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-heading font-bold text-base text-surface-800">Alert Stok Rendah</h3>
                <a href="{{ route('products.index', ['stock_status' => 'low']) }}" class="text-xs font-semibold text-accent-500 hover:text-accent-600">Lihat Semua</a>
            </div>

            @if($lowStockItems->isEmpty())
                <div class="text-center py-8 text-surface-400">
                    <svg class="w-12 h-12 mx-auto mb-2 text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm">Semua stok aman dan terpenuhi.</p>
                </div>
            @else
                <div class="divide-y divide-surface-100">
                    @foreach($lowStockItems as $item)
                        <a href="{{ route('products.show', $item) }}" class="flex items-center gap-3 py-3 hover:bg-surface-50 rounded-lg px-2 -mx-2 transition-all">
                            @if($item->image)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-10 h-10 object-cover rounded-lg border border-surface-200">
                            @else
                                <div class="w-10 h-10 bg-surface-100 rounded-lg flex items-center justify-center border border-surface-200">
                                    <svg class="w-5 h-5 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-surface-800 truncate">{{ $item->name }}</h4>
                                <p class="text-xs text-surface-400">{{ $item->sku }} • {{ $item->category->name }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-bold text-red-500">{{ $item->stock }}</span>
                                <p class="text-[10px] text-surface-400">Min. {{ $item->min_stock }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Recent Movements List --}}
        <div class="bg-white rounded-xl border border-surface-300/50 p-6 lg:col-span-2">
            <h3 class="font-heading font-bold text-base text-surface-800 mb-4">Riwayat Mutasi Stok Terbaru</h3>

            @if($recentMovements->isEmpty())
                <div class="text-center py-12 text-surface-400">
                    <svg class="w-12 h-12 mx-auto mb-2 text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm">Belum ada mutasi/aktivitas pergudangan tercatat.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-surface-200">
                                <th class="py-2.5 text-left text-xs font-semibold text-surface-500 uppercase tracking-wider">Produk</th>
                                <th class="py-2.5 text-left text-xs font-semibold text-surface-500 uppercase tracking-wider">Tipe</th>
                                <th class="py-2.5 text-right text-xs font-semibold text-surface-500 uppercase tracking-wider">Mutasi</th>
                                <th class="py-2.5 text-right text-xs font-semibold text-surface-500 uppercase tracking-wider">Sisa Stok</th>
                                <th class="py-2.5 text-left text-xs font-semibold text-surface-500 uppercase tracking-wider pl-4">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-100">
                            @foreach($recentMovements as $mov)
                                <tr>
                                    <td class="py-3">
                                        <div class="flex items-center gap-2">
                                            <div>
                                                <a href="{{ route('products.show', $mov->product) }}" class="text-sm font-semibold text-surface-800 hover:text-accent-500">{{ $mov->product->name }}</a>
                                                <p class="text-xs text-surface-400">{{ $mov->product->sku }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge {{ $mov->type_badge_class }} text-[10px] py-0.5 px-2">
                                            {{ $mov->type_label }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <span class="text-sm font-bold {{ $mov->type === 'in' ? 'text-emerald-500' : ($mov->type === 'out' ? 'text-red-500' : 'text-amber-500') }}">
                                            {{ $mov->type === 'in' ? '+' : ($mov->type === 'out' ? '-' : '') }}{{ $mov->quantity }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right text-sm font-semibold text-surface-800">
                                        {{ $mov->stock_after }}
                                    </td>
                                    <td class="py-3 text-xs text-surface-500 pl-4">
                                        {{ $mov->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

    {{-- Category breakdown list --}}
    <div class="bg-white rounded-xl border border-surface-300/50 p-6">
        <h3 class="font-heading font-bold text-base text-surface-800 mb-4">Pengelompokan Stok per Kategori</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($categorySummary as $cat)
                <div class="border border-surface-200 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full" style="background-color: 
                                {{ $cat->color === 'blue' ? '#3B82F6' : '' }}
                                {{ $cat->color === 'green' ? '#10B981' : '' }}
                                {{ $cat->color === 'yellow' ? '#F59E0B' : '' }}
                                {{ $cat->color === 'red' ? '#EF4444' : '' }}
                                {{ $cat->color === 'purple' ? '#8B5CF6' : '' }}
                                {{ $cat->color === 'gray' ? '#6B7280' : '' }}
                            "></span>
                            <span class="font-bold text-sm text-surface-800">{{ $cat->name }}</span>
                        </div>
                        <p class="text-xs text-surface-400 mt-1">{{ $cat->products_count }} jenis barang</p>
                    </div>
                    <div class="text-right">
                        <span class="text-base font-bold text-surface-700">{{ $cat->products_sum_stock ?? 0 }}</span>
                        <p class="text-[10px] text-surface-400">Total Stok</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
