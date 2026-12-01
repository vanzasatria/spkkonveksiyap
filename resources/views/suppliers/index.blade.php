@extends('layouts.app')

@section('title', 'Data Supplier')
@section('breadcrumb', 'Data Supplier')

@section('content')
<div class="space-y-5" x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Supplier</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
        </div>
        <a href="{{ route('suppliers.create') }}" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-4 py-2 rounded-md text-sm font-medium inline-flex items-center gap-2 transition-colors">
            + Tambah Supplier
        </a>
    </div>

    {{-- Summary Banner --}}
    <div class="bg-teal-50/70 border border-teal-100 rounded-lg p-4">
        <p class="text-sm font-semibold text-gray-900">
            {{ $counts['all'] }} supplier = {{ $counts['aktual'] }} Aktual + {{ $counts['kandidat'] }} Kandidat
        </p>
        <p class="text-xs text-gray-600 mt-0.5">
            Supplier aktual adalah mitra aktif konveksi, sedangkan kandidat adalah calon supplier potensial yang sedang dievaluasi.
        </p>
    </div>

    {{-- Search & Filter Bar --}}
    <form action="{{ route('suppliers.index') }}" method="GET" class="space-y-3">
        <div class="flex flex-col lg:flex-row gap-3 items-stretch lg:items-center">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, ID, atau kota..."
                       class="w-full bg-white border border-gray-300 rounded-md px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D8B8D]">
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('suppliers.index', ['search' => request('search'), 'city' => request('city')]) }}"
                   class="px-3.5 py-2 rounded-md text-xs font-medium border {{ !request('status') ? 'bg-[#0D8B8D] text-white border-[#0D8B8D]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('suppliers.index', ['status' => 'aktual', 'search' => request('search'), 'city' => request('city')]) }}"
                   class="px-3.5 py-2 rounded-md text-xs font-medium border {{ request('status') === 'aktual' ? 'bg-[#0D8B8D] text-white border-[#0D8B8D]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                    Aktual ({{ $counts['aktual'] }})
                </a>
                <a href="{{ route('suppliers.index', ['status' => 'kandidat', 'search' => request('search'), 'city' => request('city')]) }}"
                   class="px-3.5 py-2 rounded-md text-xs font-medium border {{ request('status') === 'kandidat' ? 'bg-[#0D8B8D] text-white border-[#0D8B8D]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                    Kandidat ({{ $counts['kandidat'] }})
                </a>
                <a href="{{ route('suppliers.index', ['status' => 'simulasi', 'search' => request('search'), 'city' => request('city')]) }}"
                   class="px-3.5 py-2 rounded-md text-xs font-medium border {{ request('status') === 'simulasi' ? 'bg-[#0D8B8D] text-white border-[#0D8B8D]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                    Simulasi ({{ $counts['simulasi'] }})
                </a>
            </div>
        </div>

        <div class="flex items-center justify-between text-xs text-gray-500">
            <div class="flex items-center gap-3">
                <span>Status data: <strong class="text-gray-800">{{ request('status') ? ucfirst(request('status')) : 'Semua status' }}</strong></span>
                <select name="city" onchange="this.form.submit()" class="bg-white border border-gray-300 rounded px-2.5 py-1 text-xs text-gray-700">
                    <option value="">Semua Wilayah</option>
                    @foreach ($cities as $c)
                        <option value="{{ $c }}" {{ request('city') === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded text-gray-700 font-medium">Cari</button>
            </div>
            <a href="{{ route('suppliers.index') }}" class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-gray-700 font-medium">
                Hapus filter
            </a>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500">
                        <th class="px-4 py-3 text-left font-medium">ID</th>
                        <th class="px-4 py-3 text-left font-medium">Nama supplier</th>
                        <th class="px-4 py-3 text-left font-medium">Kota</th>
                        <th class="px-4 py-3 text-left font-medium">Status data</th>
                        <th class="px-4 py-3 text-left font-medium">Verifikasi</th>
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($suppliers as $sup)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $sup->code }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('suppliers.show', $sup) }}" class="text-[#0D8B8D] hover:underline font-medium">
                                    {{ $sup->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $sup->city }}</td>
                            <td class="px-4 py-3">
                                @if ($sup->status === 'aktual')
                                    <span class="text-emerald-700 font-medium text-xs">Aktual</span>
                                @elseif ($sup->status === 'kandidat')
                                    <span class="text-gray-700 text-xs">Kandidat</span>
                                @else
                                    <span class="text-gray-400 text-xs">Tidak aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($sup->verification_status === 'terverifikasi')
                                    <span class="text-gray-800 font-medium">Terverifikasi</span>
                                @else
                                    <span class="text-gray-400">Belum diverifikasi</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('suppliers.show', $sup) }}" class="px-2.5 py-1 border border-gray-300 rounded text-xs text-gray-700 hover:bg-gray-50">Detail</a>
                                    <a href="{{ route('suppliers.edit', $sup) }}" class="px-2.5 py-1 border border-gray-300 rounded text-xs text-gray-700 hover:bg-gray-50">Edit</a>
                                    <button type="button"
                                            @click="deleteUrl = '{{ route('suppliers.destroy', $sup) }}'; deleteName = '{{ addslashes($sup->name) }}'; deleteModal = true"
                                            class="px-2.5 py-1 border border-gray-300 rounded text-xs text-red-600 hover:bg-red-50">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada data supplier ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-gray-500">
        <div>
            Menampilkan {{ $suppliers->firstItem() ?? 0 }}–{{ $suppliers->lastItem() ?? 0 }} dari {{ $suppliers->total() }} supplier &middot; 10 per halaman
        </div>
        <div>
            {{ $suppliers->links() }}
        </div>
    </div>

    {{-- Pop-up Konfirmasi Hapus --}}
    <div x-show="deleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4">
        <div class="bg-white rounded-xl max-w-sm w-full p-6 shadow-xl space-y-4" @click.away="deleteModal = false">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Konfirmasi Hapus</h3>
                    <p class="text-xs text-gray-500">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
            </div>
            <p class="text-sm text-gray-700">
                Apakah Anda yakin ingin menghapus supplier <strong x-text="deleteName"></strong>?
            </p>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="deleteModal = false" class="px-4 py-2 border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs font-medium">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
