@extends('layouts.app')

@section('title', $supplier->name . ' - Rincian Supplier')
@section('breadcrumb', 'Nilai Preferensi TOPSIS / Rincian Supplier')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-4">
            <div>
                <p class="text-xs text-gray-400 mb-1">Dashboard / Nilai Preferensi TOPSIS / Rincian Supplier</p>
                <h1 class="text-2xl font-bold text-gray-900">{{ $supplier->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $calculation->order->code }} &middot;
                    {{ $calculation->order->material->name }} {{ $calculation->order->specification }}
                    &middot; Kebutuhan {{ number_format($calculation->order->quantity, 0, ',', '.') }} {{ $calculation->order->unit }}
                </p>
            </div>
            @if ($calculation->is_simulation)
                <span class="px-3 py-1 rounded border border-teal-100 bg-teal-50/70 text-[#0D8B8D] text-[11px] font-semibold">DATA SIMULASI</span>
            @endif
        </div>

        {{-- TOPSIS Result Summary --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-teal-50/60 border border-teal-100 rounded-lg p-4">
                <p class="text-xs text-gray-500">Nilai Preferensi TOPSIS (V)</p>
                <p class="text-2xl font-bold text-[#0D8B8D] mt-1">{{ number_format($ranking->final_score, 4, ',', '.') }}</p>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-xs text-gray-500">Peringkat</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $ranking->rank }} <span class="text-sm font-medium text-gray-500">dari {{ $totalSuppliers }}</span></p>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-xs text-gray-500">Jarak ke Solusi Ideal Positif (D+)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">
                    {{ isset($ranking->d_plus) ? number_format($ranking->d_plus, 4, ',', '.') : '-' }}
                </p>
            </div>
        </div>

        {{-- Distance and preference explanation --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="rounded-lg border border-gray-200 p-4">
                <p class="text-xs text-gray-500">Jarak ke Solusi Ideal Negatif (D−)</p>
                <p class="text-lg font-bold text-gray-900 mt-1">
                    {{ isset($ranking->d_minus) ? number_format($ranking->d_minus, 4, ',', '.') : '-' }}
                </p>
            </div>
            <div class="rounded-lg border border-gray-200 p-4">
                <p class="text-xs text-gray-500">Supplier dengan Nilai Preferensi Tertinggi</p>
                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $bestRanking->supplier->name }}</p>
                <p class="text-xs text-gray-500 mt-1">V = {{ number_format($bestRanking->final_score, 4, ',', '.') }}</p>
            </div>
        </div>

        {{-- Position against the best supplier --}}
        <div class="space-y-2">
            <p class="text-sm font-semibold text-gray-900">Perbandingan nilai preferensi</p>
            <div class="w-full h-4 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-[#0D8B8D] rounded-full" style="width: {{ max(0, min(100, $ranking->final_score * 100)) }}%"></div>
            </div>
            <div class="flex justify-between text-[11px] text-gray-400">
                <span>0,0000</span>
                <span>1,0000</span>
            </div>
            <p class="text-xs text-gray-600">
                @if ($ranking->rank === 1)
                    Supplier ini memiliki nilai preferensi tertinggi dari {{ $totalSuppliers }} supplier pada pesanan ini.
                @else
                    Nilai preferensi supplier ini {{ number_format(max(0, $bestRanking->final_score - $ranking->final_score), 4, ',', '.') }}
                    lebih rendah daripada supplier peringkat pertama, {{ $bestRanking->supplier->name }}.
                @endif
            </p>
        </div>

        {{-- AHP Criteria Weights --}}
        <div class="space-y-3">
            <div>
                <p class="text-sm font-semibold text-gray-900">Bobot kriteria dari AHP</p>
                <p class="text-xs text-gray-500 mt-0.5">
                    Periode {{ $calculation->ahpPeriod->code }}
                    &middot; Consistency Ratio (CR) {{ number_format($calculation->ahp_cr_snapshot, 4, ',', '.') }}
                    @if ($calculation->ahp_cr_snapshot <= 0.10)
                        &middot; Konsisten
                    @else
                        &middot; Perlu ditinjau
                    @endif
                </p>
            </div>

            @php $weightsSnapshot = $calculation->weights_snapshot ?? []; @endphp
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @foreach ($criteria as $c)
                    @php
                        $shortName = match($c->code) {
                            'C1' => 'Harga',
                            'C2' => 'Kualitas',
                            'C3' => 'Pengiriman',
                            'C4' => 'Stok',
                            'C5' => 'Layanan',
                            default => $c->name,
                        };
                        $weight = (float) ($weightsSnapshot[$c->code] ?? 0);
                    @endphp
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-xs text-gray-500">{{ $c->code }} · {{ $shortName }}</p>
                        <p class="text-lg font-bold text-gray-900 mt-1">{{ number_format($weight * 100, 2, ',', '.') }}%</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TOPSIS Detail per Criterion --}}
        <div class="space-y-2">
            <div>
                <p class="text-sm font-semibold text-gray-900">Rincian perhitungan TOPSIS per kriteria</p>
                <p class="text-xs text-gray-500 mt-0.5">Nilai R merupakan hasil normalisasi vektor, sedangkan Y merupakan nilai normalisasi terbobot (R × bobot AHP).</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-500">
                            <th class="py-2 pr-3 text-left">Kriteria</th>
                            <th class="py-2 px-2 text-right">Nilai Input</th>
                            <th class="py-2 px-2 text-right">Bobot AHP (w)</th>
                            <th class="py-2 px-2 text-right">Normalisasi (R)</th>
                            <th class="py-2 pl-2 text-right">Terbobot (Y)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($details as $d)
                            @php
                                $criterionCode = $d->criterion->code;
                                $criterionWeight = (float) ($weightsSnapshot[$criterionCode] ?? 0);
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="py-2.5 pr-3 font-medium text-gray-800">
                                    {{ $criterionCode }} &middot; {{ $d->criterion->name }}
                                    <span class="block text-[10px] text-gray-400">{{ $d->criterion->attribute === 'cost' ? 'Cost' : 'Benefit' }}</span>
                                </td>
                                <td class="py-2.5 px-2 text-right text-gray-700 whitespace-nowrap">
                                    @if ($criterionCode === 'C1')
                                        Rp{{ number_format($d->raw_value, 0, ',', '.') }}/{{ $calculation->order->unit }}
                                    @else
                                        {{ number_format($d->raw_value, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="py-2.5 px-2 text-right font-mono text-gray-700">{{ number_format($criterionWeight, 4, ',', '.') }}</td>
                                <td class="py-2.5 px-2 text-right font-mono text-gray-700">{{ number_format($d->normalized_value, 4, ',', '.') }}</td>
                                <td class="py-2.5 pl-2 text-right font-mono font-semibold text-[#0D8B8D]">{{ number_format($d->weighted_value, 4, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Footer Formula --}}
        <div class="rounded-lg bg-gray-50 border border-gray-200 p-4 space-y-2">
            <p class="text-sm font-semibold text-gray-900">Rumus nilai preferensi TOPSIS</p>
            <p class="text-sm text-gray-700 font-mono">V = D− / (D+ + D−)</p>
            <p class="text-xs text-gray-500">
                D+ adalah jarak terhadap solusi ideal positif dan D− adalah jarak terhadap solusi ideal negatif.
                Nilai preferensi berada pada rentang 0 sampai 1; semakin besar nilai V, semakin baik peringkat supplier.
                Bobot kriteria diperoleh dari AHP.
            </p>
        </div>

        {{-- Footer Actions --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('dashboard') }}" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-5 py-2.5 rounded-md text-xs font-medium">
                &larr; Kembali ke grafik
            </a>
            <div class="flex gap-2">
                <a href="{{ route('recommendations.show', $calculation) }}" class="px-4 py-2 border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Detail Rekomendasi
                </a>
                <a href="{{ route('reports.pdf', $calculation) }}" target="_blank" rel="noopener" class="px-4 py-2 border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Cetak Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
