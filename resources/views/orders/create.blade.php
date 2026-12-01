@extends('layouts.app')

@section('title', 'Buat Pesanan Baru')
@section('breadcrumb', 'Pesanan & Perangkingan TOPSIS / Buat Pesanan')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Pesanan & Perangkingan TOPSIS</h1>
        <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-base font-semibold text-gray-900 mb-4">01 Informasi pesanan pelanggan</h2>
        <form action="{{ route('orders.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kode pesanan *</label>
                    <input type="text" name="code" value="{{ old('code', $nextCode) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama pelanggan *</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Toko Seragam Jaya" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenis bahan kain *</label>
                    <select name="material_id" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white">
                        @foreach ($materials as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah kebutuhan *</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 200) }}" min="1" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Spesifikasi kain *</label>
                    <input type="text" name="specification" value="{{ old('specification') }}" placeholder="24s · hitam · lebar 180 cm" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Satuan *</label>
                    <select name="unit" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white">
                        <option value="kg">kg</option>
                        <option value="meter">meter</option>
                        <option value="roll">roll</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Deadline pengiriman *</label>
                    <input type="date" name="deadline" value="{{ old('deadline', now()->addDays(7)->format('Y-m-d')) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                </div>
            </div>

            <div class="flex items-center justify-between pt-3">
                <p class="text-xs text-gray-500">Cocokkan jenis, spesifikasi, satuan, dan stok yang memenuhi kebutuhan. Hanya penawaran terverifikasi yang dinilai.</p>
                <button type="submit" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-5 py-2.5 rounded-md text-sm font-medium whitespace-nowrap">
                    Cari Supplier
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
