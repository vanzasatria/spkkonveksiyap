@extends('layouts.app')

@section('title', 'Pesanan & Perangkingan TOPSIS')
@section('breadcrumb', 'Pesanan & Perangkingan TOPSIS')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pesanan & Perangkingan TOPSIS</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
        </div>
        @if ($order->is_simulation)
            <span class="px-3 py-1.5 rounded border border-gray-300 text-xs font-medium text-gray-500 bg-white">DATA SIMULASI</span>
        @endif
    </div>

    {{-- Tabs --}}
    <div class="flex gap-2 border-b border-gray-200">
        <a href="{{ route('orders.index') }}" class="px-4 py-2 text-sm font-semibold text-[#0D8B8D] border-b-2 border-[#0D8B8D]">
            Pesanan & Ranking
        </a>
        <a href="{{ route('history.index') }}" class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">
            Riwayat & Laporan
        </a>
    </div>

    {{-- 01 Informasi Pesanan Pelanggan --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5" x-data="{ editingOrder: false }">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-gray-900">01 Informasi pesanan pelanggan</h2>
            <button type="button" @click="editingOrder = !editingOrder"
                    class="px-3 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50"
                    x-text="editingOrder ? 'Batal Edit' : 'Edit Pesanan'"></button>
        </div>

        <div x-show="!editingOrder">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Kode pesanan *</label>
                    <div class="border border-gray-200 bg-gray-50 rounded px-3 py-2 font-medium text-gray-900">{{ $order->code }}</div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Nama pelanggan *</label>
                    <div class="border border-gray-200 bg-gray-50 rounded px-3 py-2 text-gray-900">{{ $order->customer_name }}</div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Jenis bahan kain *</label>
                    <div class="border border-gray-200 bg-gray-50 rounded px-3 py-2 text-gray-900">{{ $order->material->name }}</div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Jumlah kebutuhan *</label>
                    <div class="border border-gray-200 bg-gray-50 rounded px-3 py-2 text-gray-900">{{ number_format($order->quantity, 0, ',', '.') }}</div>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Spesifikasi kain *</label>
                    <div class="border border-gray-200 bg-gray-50 rounded px-3 py-2 text-gray-900">{{ $order->specification ?: '-' }}</div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Satuan *</label>
                    <div class="border border-gray-200 bg-gray-50 rounded px-3 py-2 text-gray-900">{{ $order->unit }}</div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Deadline pengiriman *</label>
                    <div class="border border-gray-200 bg-gray-50 rounded px-3 py-2 text-gray-900">{{ $order->deadline->format('d / m / Y') }}</div>
                </div>
            </div>
        </div>

        <form x-show="editingOrder" x-cloak action="{{ route('orders.update', $order) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kode pesanan *</label>
                    <input type="text" name="code" value="{{ $order->code }}" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama pelanggan *</label>
                    <input type="text" name="customer_name" value="{{ $order->customer_name }}" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenis bahan kain *</label>
                    <select name="material_id" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
                        @foreach ($materials as $m)
                            <option value="{{ $m->id }}" {{ $order->material_id === $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah kebutuhan *</label>
                    <input type="number" name="quantity" value="{{ (int) $order->quantity }}" min="1" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Spesifikasi kain</label>
                    <input type="text" name="specification" value="{{ $order->specification }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Satuan *</label>
                    <select name="unit" class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
                        <option value="kg" {{ $order->unit === 'kg' ? 'selected' : '' }}>kg</option>
                        <option value="meter" {{ $order->unit === 'meter' ? 'selected' : '' }}>meter</option>
                        <option value="roll" {{ $order->unit === 'roll' ? 'selected' : '' }}>roll</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Deadline pengiriman *</label>
                    <input type="date" name="deadline" value="{{ $order->deadline->format('Y-m-d') }}" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-4 py-2 rounded-md text-xs font-medium">
                    Simpan Perubahan Pesanan
                </button>
            </div>
        </form>

        <p class="text-xs text-gray-400 mt-3">
            Cocokkan jenis, spesifikasi, satuan, dan stok &ge; {{ number_format($order->quantity, 0, ',', '.') }} {{ $order->unit }}. Hanya penawaran terverifikasi yang dinilai.
        </p>
    </div>

    {{-- 02 Penilaian & Ranking SAW --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-gray-900">02 Penilaian & ranking TOPSIS</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ $matchedOffers->count() }} penawaran cocok &middot; {{ $order->material->name }} {{ $order->specification }}
                </p>
                @if ($activePeriod)
                    <p class="text-xs font-semibold text-gray-800 mt-1">
                        {{ $activePeriod->code }}:
                        @foreach ($activePeriod->weights as $w)
                            {{ $w->criterion->name }} {{ round($w->weight * 100) }}%{{ !$loop->last ? ' · ' : '' }}
                        @endforeach
                        &middot; CR {{ number_format($activePeriod->result?->cr ?? 0, 4, ',', '.') }} ({{ $activePeriod->result?->is_consistent ? 'konsisten' : 'tidak konsisten' }})
                    </p>
                @endif
            </div>

            @if ($latestCalculation)
                <a href="{{ route('recommendations.show', $latestCalculation) }}"
                   class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-4 py-2 rounded-md text-xs font-medium whitespace-nowrap">
                    Lihat Detail Rekomendasi
                </a>
            @endif
        </div>

        <form action="{{ route('orders.ranking.calculate', $order) }}" method="POST">
            @csrf
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-y border-gray-200 text-xs text-gray-500">
                            <th class="px-3 py-2.5 text-left font-medium">Supplier</th>
                            <th class="px-2 py-2.5 text-left font-medium">Harga / {{ $order->unit }}</th>
                            <th class="px-2 py-2.5 text-center font-medium">Kualitas</th>
                            <th class="px-2 py-2.5 text-center font-medium">Kirim</th>
                            <th class="px-2 py-2.5 text-center font-medium">Stok</th>
                            <th class="px-2 py-2.5 text-center font-medium">Layan</th>
                            <th class="px-3 py-2.5 text-left font-medium">Normalisasi vektor (R)</th>
                            <th class="px-3 py-2.5 text-left font-medium">Normalisasi terbobot (Y)</th>
                            <th class="px-2 py-2.5 text-right font-medium">D+</th>
                            <th class="px-2 py-2.5 text-right font-medium">D−</th>
                            <th class="px-2 py-2.5 text-right font-medium">Preferensi (V)</th>
                            <th class="px-2 py-2.5 text-center font-medium">Rank</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php
                            $rankingsMap = $latestCalculation ? $latestCalculation->rankings->keyBy('supplier_id') : collect();
                            $detailsMap = $latestCalculation ? $latestCalculation->details->groupBy('supplier_id') : collect();
                            $rows = $matchedOffers->sortBy(fn ($offer) => $rankingsMap[$offer->supplier_id]->rank ?? 999);
                        @endphp

                        @forelse ($rows as $offer)
                            @php
                                $supId = $offer->supplier_id;
                                $supAssessments = $existingAssessments[$supId] ?? collect();
                                $rankRow = $rankingsMap[$supId] ?? null;
                                $supDetails = $detailsMap[$supId] ?? collect();
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2.5 font-medium">
                                    @if ($latestCalculation && $rankRow)
                                        <a href="{{ route('recommendations.supplier', [$latestCalculation, $offer->supplier]) }}" class="text-[#0D8B8D] hover:underline">
                                            {{ $offer->supplier->name }}
                                        </a>
                                    @else
                                        <span class="text-gray-900">{{ $offer->supplier->name }}</span>
                                    @endif
                                </td>

                                @foreach ($criteria as $c)
                                    @php
                                        $existingVal = $supAssessments->firstWhere('criteria_id', $c->id)?->raw_value;
                                        if ($existingVal === null && $c->code === 'C1') {
                                            $existingVal = $offer->unit_price;
                                        } elseif ($existingVal === null) {
                                            $existingVal = 4;
                                        }
                                    @endphp
                                    <td class="px-2 py-2 text-center">
                                        @if ($c->code === 'C1')
                                            <input type="number" name="assessments[{{ $supId }}][{{ $c->id }}]"
                                                   value="{{ (int) $existingVal }}" min="1" required
                                                   class="w-24 border border-gray-300 rounded px-2 py-1 text-xs text-right font-mono">
                                        @else
                                            <select name="assessments[{{ $supId }}][{{ $c->id }}]"
                                                    class="w-14 border border-gray-300 rounded px-1 py-1 text-xs text-center bg-white">
                                                @foreach ([1,2,3,4,5] as $skala)
                                                    <option value="{{ $skala }}" {{ (int) $existingVal === $skala ? 'selected' : '' }}>{{ $skala }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </td>
                                @endforeach

                                <td class="px-3 py-2.5 font-mono text-xs text-gray-600 whitespace-nowrap">
                                    @if ($supDetails->count() > 0)
                                        {{ $supDetails->sortBy('criterion.sort_order')->map(fn ($d) => number_format((float) $d->normalized_value, 4, ',', '.'))->implode(' / ') }}
                                    @else
                                        <span class="text-gray-400">Belum dihitung</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 font-mono text-xs text-gray-600 whitespace-nowrap">
                                    @if ($supDetails->count() > 0)
                                        {{ $supDetails->sortBy('criterion.sort_order')->map(fn ($d) => number_format((float) $d->weighted_value, 4, ',', '.'))->implode(' / ') }}
                                    @else
                                        <span class="text-gray-400">Belum dihitung</span>
                                    @endif
                                </td>
                                <td class="px-2 py-2.5 text-right font-mono text-gray-700">
                                    {{ $rankRow && isset($rankRow->d_plus) ? number_format((float) $rankRow->d_plus, 4, ',', '.') : '-' }}
                                </td>
                                <td class="px-2 py-2.5 text-right font-mono text-gray-700">
                                    {{ $rankRow && isset($rankRow->d_minus) ? number_format((float) $rankRow->d_minus, 4, ',', '.') : '-' }}
                                </td>
                                <td class="px-2 py-2.5 text-right font-mono font-semibold text-gray-900">
                                    {{ $rankRow ? number_format((float) $rankRow->final_score, 4, ',', '.') : '-' }}
                                </td>
                                <td class="px-2 py-2.5 text-center font-bold {{ ($rankRow?->rank === 1) ? 'text-[#0D8B8D]' : 'text-gray-700' }}">
                                    {{ $rankRow ? $rankRow->rank : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="px-4 py-6 text-center text-gray-500">
                                    Tidak ada supplier terverifikasi yang memenuhi stok dan deadline pesanan ini. Tambahkan penawaran bahan pada halaman Detail Supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-4 pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-400">C2–C5 berskala 1–5. R = normalisasi vektor dan Y = normalisasi terbobot menggunakan bobot AHP. D+ dan D− adalah jarak terhadap solusi ideal positif dan negatif.</p>
                @if ($matchedOffers->count() > 0)
                    <button type="submit" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-5 py-2 rounded-md text-xs font-medium whitespace-nowrap">
                        Hitung & Perbarui Ranking TOPSIS
                    </button>
                @endif
            </div>
        </form>
    </div>

    {{-- 03 Formula Footer --}}
    <div class="bg-teal-50/70 border border-teal-100 rounded-lg px-4 py-3 text-xs text-gray-700">
        03 Tahapan TOPSIS: R<sub>ij</sub> = X<sub>ij</sub> / √ΣX<sub>ij</sub>² &middot; Y<sub>ij</sub> = w<sub>j</sub> × R<sub>ij</sub> &middot; D+ = √Σ(Y<sub>ij</sub> − A<sub>j</sub>+)² &middot; D− = √Σ(Y<sub>ij</sub> − A<sub>j</sub>−)² &middot; V<sub>i</sub> = D− / (D+ + D−). Nilai V terbesar menjadi peringkat pertama.
    </div>
</div>
@endsection
