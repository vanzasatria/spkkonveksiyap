@extends('layouts.app')

@section('title', 'Master Data')
@section('breadcrumb', 'Master Data')

@section('content')
<div class="space-y-6" x-data="{ showMaterialModal: false, editMaterial: null, showCriteriaModal: false, editCriterion: null }">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Master Data</h1>
        <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
    </div>

    {{-- 01 Jenis Bahan Kain --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-semibold text-gray-900">01 Jenis bahan kain</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pilih nama bahan untuk melihat supplier penyedia dan penawarannya.</p>
            </div>
            <button @click="editMaterial = { id: null, code: '', name: '', definition: '', unit: 'kg' }; showMaterialModal = true"
                    class="px-3.5 py-2 bg-teal-50 hover:bg-teal-100 text-[#0D8B8D] rounded-md text-xs font-semibold transition-colors">
                Tambah / Edit Bahan
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500">
                        <th class="py-2.5 text-left font-medium">Kode</th>
                        <th class="py-2.5 text-left font-medium">Nama bahan</th>
                        <th class="py-2.5 text-left font-medium">Definisi / penggunaan</th>
                        <th class="py-2.5 text-left font-medium">Satuan</th>
                        <th class="py-2.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($materials as $mat)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2.5 font-mono text-xs text-gray-600">{{ $mat->code }}</td>
                            <td class="py-2.5">
                                <a href="{{ route('suppliers.index', ['search' => $mat->name]) }}" class="text-[#0D8B8D] hover:underline font-medium">
                                    {{ $mat->name }}
                                </a>
                            </td>
                            <td class="py-2.5 text-gray-600">{{ $mat->definition }}</td>
                            <td class="py-2.5 text-gray-700">{{ $mat->unit }}</td>
                            <td class="py-2.5 text-right space-x-2">
                                <button @click="editMaterial = {{ $mat->toJson() }}; showMaterialModal = true" class="text-xs text-gray-600 hover:text-[#0D8B8D]">Edit</button>
                                <a href="{{ route('suppliers.index') }}" class="text-xs text-[#0D8B8D] hover:underline font-medium">Lihat supplier &rarr;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 02 Kriteria Penilaian --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-semibold text-gray-900">02 Kriteria penilaian</h2>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500">
                        <th class="py-2.5 text-left font-medium">Kode</th>
                        <th class="py-2.5 text-left font-medium">Nama kriteria</th>
                        <th class="py-2.5 text-left font-medium">Definisi operasional</th>
                        <th class="py-2.5 text-left font-medium">Atribut</th>
                        <th class="py-2.5 text-left font-medium">Skala</th>
                        <th class="py-2.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($criteria as $crit)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2.5 font-mono text-xs text-gray-600">{{ $crit->code }}</td>
                            <td class="py-2.5 font-medium text-gray-900">{{ $crit->name }}</td>
                            <td class="py-2.5 text-gray-600">{{ $crit->definition }}</td>
                            <td class="py-2.5">
                                <span class="text-xs font-medium {{ $crit->attribute === 'cost' ? 'text-amber-700' : 'text-emerald-700' }}">
                                    {{ ucfirst($crit->attribute) }}
                                </span>
                            </td>
                            <td class="py-2.5 text-gray-700 text-xs">{{ $crit->unit }}</td>
                            <td class="py-2.5 text-right">
                                <button @click="editCriterion = {{ $crit->toJson() }}; showCriteriaModal = true" class="text-xs text-[#0D8B8D] hover:underline">Edit</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="text-xs text-gray-400 mt-4">Skala C2–C5: 1 Sangat buruk &middot; 2 Buruk &middot; 3 Cukup &middot; 4 Baik &middot; 5 Sangat baik</p>
    </div>

    {{-- Formula Info Footer --}}
    <div class="bg-teal-50/70 border border-teal-100 rounded-lg px-4 py-3 text-xs text-gray-700">
        Normalisasi TOPSIS: Cost = min(x) / x; Benefit = x / max(x). Spesifikasi, satuan, dan skala harus sama dalam satu pesanan.
    </div>

    {{-- Modal Material --}}
    <div x-show="showMaterialModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6 space-y-4" @click.away="showMaterialModal = false">
            <h3 class="text-lg font-semibold text-gray-900" x-text="editMaterial?.id ? 'Edit Bahan Kain' : 'Tambah Bahan Kain'"></h3>
            <form :action="editMaterial?.id ? `/materials/${editMaterial.id}` : '{{ route('materials.store') }}'" method="POST" class="space-y-3">
                @csrf
                <template x-if="editMaterial?.id"><input type="hidden" name="_method" value="PUT"></template>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kode Bahan</label>
                    <input type="text" name="code" x-model="editMaterial.code" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Bahan</label>
                    <input type="text" name="name" x-model="editMaterial.name" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Definisi / Penggunaan</label>
                    <input type="text" name="definition" x-model="editMaterial.definition" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Satuan</label>
                    <select name="unit" x-model="editMaterial.unit" class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
                        <option value="kg">kg</option>
                        <option value="meter">meter</option>
                        <option value="roll">roll</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showMaterialModal = false" class="px-4 py-2 border border-gray-300 rounded text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#0D8B8D] text-white rounded text-sm font-medium">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Criteria --}}
    <div x-show="showCriteriaModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6 space-y-4" @click.away="showCriteriaModal = false">
            <h3 class="text-lg font-semibold text-gray-900">Edit Kriteria Penilaian</h3>
            <form :action="`/criteria/${editCriterion?.id}`" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kode</label>
                    <input type="text" name="code" x-model="editCriterion.code" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kriteria</label>
                    <input type="text" name="name" x-model="editCriterion.name" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Definisi Operasional</label>
                    <input type="text" name="definition" x-model="editCriterion.definition" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Atribut</label>
                    <select name="attribute" x-model="editCriterion.attribute" class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
                        <option value="cost">Cost</option>
                        <option value="benefit">Benefit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Skala / Satuan</label>
                    <input type="text" name="unit" x-model="editCriterion.unit" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCriteriaModal = false" class="px-4 py-2 border border-gray-300 rounded text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#0D8B8D] text-white rounded text-sm font-medium">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
