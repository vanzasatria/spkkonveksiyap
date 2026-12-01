@extends('layouts.app')

@section('title', $supplier->name)
@section('breadcrumb', 'Data Supplier / Detail')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $supplier->name }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $supplier->code }} &middot; {{ $supplier->city }} &middot; {{ ucfirst($supplier->status) }} &middot; {{ $supplier->verification_status === 'terverifikasi' ? 'Terverifikasi' : 'Belum diverifikasi' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('suppliers.edit', $supplier) }}" class="px-3.5 py-2 border border-gray-300 rounded-md text-sm text-gray-700 bg-white hover:bg-gray-50">Edit Supplier</a>
            <a href="{{ route('suppliers.index') }}" class="px-3.5 py-2 bg-[#0D8B8D] text-white rounded-md text-sm hover:bg-[#09696B]">&larr; Kembali</a>
        </div>
    </div>

    {{-- Identitas Supplier --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Informasi Identitas Supplier</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div><span class="text-gray-500 block text-xs">Alamat</span><span class="text-gray-900">{{ $supplier->address ?: '-' }}</span></div>
            <div><span class="text-gray-500 block text-xs">Kontak Person</span><span class="text-gray-900">{{ $supplier->contact_person ?: '-' }}</span></div>
            <div><span class="text-gray-500 block text-xs">Telepon / Email</span><span class="text-gray-900">{{ $supplier->phone ?: '-' }} / {{ $supplier->email ?: '-' }}</span></div>
        </div>
        @if ($supplier->notes)
            <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-600">
                <strong>Catatan:</strong> {{ $supplier->notes }}
            </div>
        @endif
    </div>

    {{-- Daftar Bahan yang Disediakan --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">Daftar Bahan yang Disediakan</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500">
                        <th class="py-2 text-left">Bahan Kain</th>
                        <th class="py-2 text-left">Spesifikasi</th>
                        <th class="py-2 text-left">Harga Satuan</th>
                        <th class="py-2 text-left">Kapasitas Stok</th>
                        <th class="py-2 text-left">Lead Time</th>
                        <th class="py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($supplier->supplierMaterials as $sm)
                        <tr>
                            <td class="py-2.5 font-medium text-gray-900">{{ $sm->material->name }}</td>
                            <td class="py-2.5 text-gray-600">{{ $sm->specification ?: '-' }}</td>
                            <td class="py-2.5 text-gray-800">Rp{{ number_format($sm->unit_price, 0, ',', '.') }} / {{ $sm->material->unit }}</td>
                            <td class="py-2.5 text-gray-700">{{ number_format($sm->stock_capacity, 0, ',', '.') }} {{ $sm->material->unit }}</td>
                            <td class="py-2.5 text-gray-700">{{ $sm->lead_time_days }} hari</td>
                            <td class="py-2.5 text-right">
                                <form action="{{ route('suppliers.materials.detach', [$supplier, $sm]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-gray-500">Belum ada penawaran bahan kain.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form action="{{ route('suppliers.materials.attach', $supplier) }}" method="POST" class="pt-4 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Bahan Kain</label>
                <select name="material_id" class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-xs bg-white">
                    @foreach ($materials as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->unit }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Spesifikasi</label>
                <input type="text" name="specification" placeholder="24s · hitam" class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="unit_price" required min="0" class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Stok & Lead Time (hari)</label>
                <div class="flex gap-1.5">
                    <input type="number" name="stock_capacity" required min="0" placeholder="Stok" class="w-1/2 border border-gray-300 rounded px-2 py-1.5 text-xs">
                    <input type="number" name="lead_time_days" required min="1" value="3" placeholder="Hari" class="w-1/2 border border-gray-300 rounded px-2 py-1.5 text-xs">
                </div>
            </div>
            <button type="submit" class="bg-[#0D8B8D] text-white px-3 py-1.5 rounded text-xs font-medium hover:bg-[#09696B]">+ Tambah Bahan</button>
        </form>
    </div>

    {{-- Riwayat Hasil Rekomendasi --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Riwayat Hasil Rekomendasi & Pesanan</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500">
                        <th class="py-2 text-left">Kode Pesanan</th>
                        <th class="py-2 text-left">Bahan Kain</th>
                        <th class="py-2 text-left">Nilai TOPSIS</th>
                        <th class="py-2 text-left">Peringkat</th>
                        <th class="py-2 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($supplier->rankings as $rank)
                        <tr>
                            <td class="py-2.5 font-medium text-gray-900">{{ $rank->calculationResult->order->code }}</td>
                            <td class="py-2.5 text-gray-700">{{ $rank->calculationResult->order->material->name }}</td>
                            <td class="py-2.5 font-mono text-gray-800">{{ number_format($rank->final_score, 4, ',', '.') }}</td>
                            <td class="py-2.5 font-semibold text-gray-900">#{{ $rank->rank }}</td>
                            <td class="py-2.5 text-right">
                                <a href="{{ route('recommendations.supplier', [$rank->calculationResult, $supplier]) }}" class="text-xs text-[#0D8B8D] hover:underline">Lihat rincian &rarr;</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-500">Belum pernah masuk perhitungan rekomendasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
