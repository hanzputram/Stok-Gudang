@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page-title', 'Kategori Barang')
@section('page-subtitle', 'Kelola kelompok atau klasifikasi jenis barang di gudang')

@section('content')
<div class="space-y-6">

    {{-- Action Bar --}}
    <div class="flex justify-between items-center bg-white p-4 rounded-xl border border-surface-300/50 shadow-card">
        <div class="text-sm font-medium text-surface-600">
            Total Kategori: <span class="font-bold text-surface-800">{{ $categories->count() }}</span>
        </div>
        <a href="{{ route('categories.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kategori
        </a>
    </div>

    {{-- Kategori Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($categories as $category)
            <div class="bg-white rounded-xl border border-surface-300/50 p-6 flex flex-col justify-between hover:shadow-card-hover transition-all duration-300">
                <div>
                    <div class="flex justify-between items-start mb-3">
                        <span class="badge {{ $category->badge_class }}">
                            {{ $category->name }}
                        </span>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('categories.edit', $category) }}" class="btn-ghost p-1.5 text-surface-400 hover:text-accent-500 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </a>
                            <button @click="$dispatch('open-delete-modal', { action: '{{ route('categories.destroy', $category) }}', name: '{{ $category->name }}' })"
                                    class="btn-ghost p-1.5 text-surface-400 hover:text-red-500 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <p class="text-sm text-surface-600 line-clamp-2 min-h-[40px] mb-4">
                        {{ $category->description ?: 'Tidak ada deskripsi untuk kategori ini.' }}
                    </p>
                </div>
                <div class="border-t border-surface-100 pt-4 flex justify-between items-center text-xs font-semibold text-surface-500 font-heading">
                    <div>
                        {{ $category->products_count }} jenis barang
                    </div>
                    <div>
                        Total Stok: <span class="text-surface-800 text-sm font-bold">{{ $category->products_sum_stock ?? 0 }}</span>
                    </div>
                </div>
            </div>
        @endforeach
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
