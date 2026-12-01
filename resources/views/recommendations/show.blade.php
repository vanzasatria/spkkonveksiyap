@extends('layouts.app')

@section('title', 'Detail Rekomendasi')
@section('breadcrumb', 'Detail Rekomendasi')

@section('content')
<div class="space-y-5">
    {{-- Title & Top Nav --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Rekomendasi</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
        </div>
        @if ($calculation->is_simulation)
            <span class="px-3 py-1.5 rounded border border-gray-300 text-xs font-medium text-gray-500 bg-white">DATA SIMULASI</span>
        @endif
    </div>

    <div class="flex items-center justify-between">
        <a href="{{ route('orders.ranking', $calculation->order) }}" class="px-3.5 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50">
            &larr; Pesanan & Ranking
        </a>
        <a href="{{ route('whatif.index', ['order_id' => $calculation->order_id]) }}" class="px-3.5 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50">
            What-If Analysis
        </a>
    </div>

    {{-- Order Context Card --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <p class="text-sm font-semibold text-gray-900">{{ $calculation->order->code }} &middot; {{ $calculation->order->customer_name }}</p>
        <p class="text-xs text-gray-500 mt-0.5">
            {{ $calculation->order->material->name }} {{ $calculation->order->specification }}
            &middot; Kebutuhan {{ number_format($calculation->order->quantity, 0, ',', '.') }} {{ $calculation->order->unit }}
            &middot; Deadline {{ $calculation->order->deadline->translatedFormat('d F Y') }}
        </p>
    </div>

    {{-- Top Recommendation Banner --}}
    @php
        $rank1 = $topTwo->get(0);
        $rank2 = $topTwo->get(1);
        $diff = ($rank1 && $rank2) ? ($rank1->final_score - $rank2->final_score) : 0;
        $rec = $calculation->recommendation;
    @endphp

    @if ($rank1)
        <div class="bg-teal-50/70 border border-teal-200 rounded-lg p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold text-[#0D8B8D] uppercase tracking-wider">PERINGKAT 1 &middot; REKOMENDASI SISTEM TOPSIS</p>
                <h2 class="text-xl font-bold text-gray-900 mt-1">{{ $rank1->supplier->name }}</h2>
                <p class="text-xs text-gray-600 mt-1">
                    {{ ucfirst($rank1->supplier->status) }} &middot; Nilai preferensi (V) = {{ number_format($rank1->final_score, 4, ',', '.') }}
                    @if ($rank2)
                        &middot; Selisih {{ number_format($diff, 4, ',', '.') }} dari {{ $rank2->supplier->name }}
                    @endif
                </p>
                @if ($rec && $rec->decided_supplier_id)
                    <p class="text-xs font-semibold text-emerald-700 mt-2">
                        Keputusan Admin: {{ $rec->decidedSupplier->name }} ({{ $rec->decided_at?->format('d/m/Y H:i') }})
                    </p>
                @endif
            </div>
            <form action="{{ route('recommendations.decide', $calculation) }}" method="POST">
                @csrf
                <input type="hidden" name="decided_supplier_id" value="{{ $rank1->supplier_id }}">
                <button type="submit" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-5 py-2.5 rounded-md text-xs font-medium whitespace-nowrap">
                    Pilih Supplier
                </button>
            </form>
        </div>
    @endif

    {{-- TOPSIS Calculation Transparency --}}
    @if ($rank1)
        <div class="bg-white rounded-lg border border-gray-200 p-5 space-y-4">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Transparansi Perhitungan TOPSIS</h3>
                <p class="text-xs text-gray-500 mt-1">
                    Perbandingan nilai kriteria, normalisasi, dan normalisasi terbobot untuk supplier dengan peringkat tertinggi.
                    Bobot kriteria berasal dari perhitungan AHP yang disimpan pada snapshot perhitungan ini.
                </p>
            </div>

            @php
                $d1Map = $calculation->details->where('supplier_id', $rank1->supplier_id)->keyBy('criteria_id');
                $d2Map = $rank2 ? $calculation->details->where('supplier_id', $rank2->supplier_id)->keyBy('criteria_id') : collect();
                $weightsSnapshot = $calculation->weights_snapshot ?? [];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-xs text-gray-500">
                            <th class="py-2.5 pr-3 text-left font-medium">Kriteria</th>
                            <th class="py-2.5 px-2 text-right font-medium">Nilai {{ $rank1->supplier->name }}</th>
                            @if ($rank2)
                                <th class="py-2.5 px-2 text-right font-medium">Nilai {{ $rank2->supplier->name }}</th>
                            @endif
                            <th class="py-2.5 px-2 text-right font-medium">Bobot AHP (w)</th>
                            <th class="py-2.5 px-2 text-right font-medium">Normalisasi R</th>
                            @if ($rank2)
                                <th class="py-2.5 px-2 text-right font-medium">R Peringkat 2</th>
                            @endif
                            <th class="py-2.5 px-2 text-right font-medium">Terbobot Y</th>
                            @if ($rank2)
                                <th class="py-2.5 pl-2 text-right font-medium">Y Peringkat 2</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($criteria as $c)
                            @php
                                $d1 = $d1Map[$c->id] ?? null;
                                $d2 = $d2Map[$c->id] ?? null;
                                $w = $weightsSnapshot[$c->code] ?? 0;
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="py-2.5 pr-3 font-medium text-gray-900">
                                    {{ $c->code }} {{ $c->name }}
                                    <span class="text-[10px] text-gray-400">({{ $c->attribute === 'cost' ? 'Cost' : 'Benefit' }})</span>
                                </td>
                                <td class="py-2.5 px-2 text-right text-gray-700 whitespace-nowrap">
                                    @if ($c->code === 'C1')
                                        Rp{{ number_format($d1?->raw_value ?? 0, 0, ',', '.') }}/{{ $calculation->order->unit }}
                                    @else
                                        {{ number_format($d1?->raw_value ?? 0, 0, ',', '.') }}
                                    @endif
                                </td>
                                @if ($rank2)
                                    <td class="py-2.5 px-2 text-right text-gray-700 whitespace-nowrap">
                                        @if ($c->code === 'C1')
                                            Rp{{ number_format($d2?->raw_value ?? 0, 0, ',', '.') }}/{{ $calculation->order->unit }}
                                        @else
                                            {{ number_format($d2?->raw_value ?? 0, 0, ',', '.') }}
                                        @endif
                                    </td>
                                @endif
                                <td class="py-2.5 px-2 text-right font-mono text-gray-700">{{ number_format($w, 4, ',', '.') }}</td>
                                <td class="py-2.5 px-2 text-right font-mono text-gray-700">{{ number_format($d1?->normalized_value ?? 0, 4, ',', '.') }}</td>
                                @if ($rank2)
                                    <td class="py-2.5 px-2 text-right font-mono text-gray-700">{{ number_format($d2?->normalized_value ?? 0, 4, ',', '.') }}</td>
                                @endif
                                <td class="py-2.5 px-2 text-right font-mono text-gray-900">{{ number_format($d1?->weighted_value ?? 0, 4, ',', '.') }}</td>
                                @if ($rank2)
                                    <td class="py-2.5 pl-2 text-right font-mono text-gray-700">{{ number_format($d2?->weighted_value ?? 0, 4, ',', '.') }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Ideal distance and preference values are calculated per supplier, not per criterion. --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ([$rank1, $rank2] as $index => $ranking)
                    @if ($ranking)
                        <div class="rounded-lg border {{ $index === 0 ? 'border-teal-200 bg-teal-50/50' : 'border-gray-200 bg-gray-50' }} p-4">
                            <p class="text-xs font-semibold text-gray-800">
                                {{ $ranking->rank }}. {{ $ranking->supplier->name }}
                            </p>
                            <div class="grid grid-cols-3 gap-2 mt-3">
                                <div>
                                    <p class="text-[10px] text-gray-500">D+ (ideal positif)</p>
                                    <p class="font-mono text-sm font-semibold text-gray-900">{{ isset($ranking->d_plus) ? number_format($ranking->d_plus, 4, ',', '.') : '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-500">D− (ideal negatif)</p>
                                    <p class="font-mono text-sm font-semibold text-gray-900">{{ isset($ranking->d_minus) ? number_format($ranking->d_minus, 4, ',', '.') : '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-500">Preferensi V</p>
                                    <p class="font-mono text-sm font-bold {{ $index === 0 ? 'text-[#0D8B8D]' : 'text-gray-900' }}">{{ number_format($ranking->final_score, 4, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <p class="text-[11px] text-gray-500">
                Keterangan: R adalah matriks ternormalisasi, Y = w × R adalah matriks ternormalisasi terbobot.
                D+ merupakan jarak terhadap solusi ideal positif, D− merupakan jarak terhadap solusi ideal negatif,
                dan V = D− / (D+ + D−). Nilai V terbesar menjadi peringkat terbaik.
            </p>
        </div>
    @endif

    {{-- Other Rankings --}}
    @if ($others->count() > 0)
        <div class="bg-white rounded-lg border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Peringkat Supplier Lainnya</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-500">
                            <th class="py-2 text-left font-medium">Peringkat</th>
                            <th class="py-2 text-left font-medium">Supplier</th>
                            <th class="py-2 text-right font-medium">D+</th>
                            <th class="py-2 text-right font-medium">D−</th>
                            <th class="py-2 text-right font-medium">Preferensi (V)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($others as $other)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2.5 text-gray-700">{{ $other->rank }}</td>
                                <td class="py-2.5">
                                    <a href="{{ route('recommendations.supplier', [$calculation, $other->supplier]) }}" class="font-medium text-gray-800 hover:text-[#0D8B8D]">
                                        {{ $other->supplier->name }}
                                    </a>
                                </td>
                                <td class="py-2.5 text-right font-mono text-gray-700">{{ isset($other->d_plus) ? number_format($other->d_plus, 4, ',', '.') : '-' }}</td>
                                <td class="py-2.5 text-right font-mono text-gray-700">{{ isset($other->d_minus) ? number_format($other->d_minus, 4, ',', '.') : '-' }}</td>
                                <td class="py-2.5 text-right font-mono font-semibold text-gray-900">{{ number_format($other->final_score, 4, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Footer Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
        <div class="text-xs text-gray-500 space-y-0.5">
            <p class="font-semibold text-[#0D8B8D]">
                {{ $rec?->status === 'diputuskan' ? 'Keputusan tersimpan' : ($rec?->status === 'disimpan' ? 'Rekomendasi tersimpan' : 'Belum disimpan') }}
            </p>
            <p>
                Bobot {{ $calculation->ahpPeriod->code }}
                &middot; CR {{ number_format($calculation->ahp_cr_snapshot, 4, ',', '.') }}
                &middot; Normalisasi terhadap {{ $calculation->rankings->count() }} penawaran sesuai pesanan.
            </p>
            <p>Rekomendasi membantu keputusan; pilihan akhir ditentukan oleh admin.</p>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('recommendations.save', $calculation) }}" method="POST">
                @csrf
                <button type="submit" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-5 py-2.5 rounded-md text-xs font-medium">
                    Simpan Rekomendasi
                </button>
            </form>
            <a href="{{ route('reports.pdf', $calculation) }}" target="_blank" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-md text-xs font-medium">
                Cetak Laporan
            </a>
        </div>
    </div>
</div>
@endsection
