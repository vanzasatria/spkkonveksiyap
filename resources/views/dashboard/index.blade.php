@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Page Title Banner with Subtle Gradient --}}
    <div class="bg-gradient-to-r from-[#0A6E70] via-[#0D8B8D] to-[#17A2A4] rounded-xl p-5 sm:p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard SPK YAP KONVEKSI</h1>
            <p class="text-sm text-teal-100 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
        </div>
        <div class="flex items-center gap-3">
            @if ($latestCalculation?->is_simulation)
                <span class="px-3 py-1.5 rounded-lg border border-white/25 text-xs font-medium text-teal-50 bg-white/10 backdrop-blur-sm">DATA SIMULASI</span>
            @endif
            <a href="{{ route('orders.create') }}" class="bg-white text-[#075E60] hover:bg-teal-50 px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition-colors inline-flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                Buat Pesanan Baru
            </a>
        </div>
    </div>

    {{-- Section 1: Ringkasan Sistem (6 Stat Cards) --}}
    <div>
        <h2 class="text-sm font-semibold text-gray-800 mb-3">Ringkasan sistem</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $statCards = [
                    ['label' => 'Total Supplier', 'val' => $stats['total_suppliers'], 'icon' => 'users', 'link' => route('suppliers.index'), 'linkText' => 'Lihat rincian'],
                    ['label' => 'Supplier Aktual', 'val' => $stats['actual_suppliers'], 'icon' => 'check-circle', 'link' => route('suppliers.index', ['status' => 'aktual']), 'linkText' => 'Lihat rincian'],
                    ['label' => 'Kandidat Supplier', 'val' => $stats['candidate_suppliers'], 'icon' => 'user-plus', 'link' => route('suppliers.index', ['status' => 'kandidat']), 'linkText' => 'Lihat rincian'],
                    ['label' => 'Total Jenis Bahan', 'val' => $stats['total_materials'], 'icon' => 'layers', 'link' => route('master.index'), 'linkText' => 'Lihat rincian'],
                    ['label' => 'Total Pesanan', 'val' => $stats['total_orders'], 'icon' => 'shopping-bag', 'link' => route('orders.index'), 'linkText' => 'Lihat pesanan'],
                    ['label' => 'Rekomendasi Selesai', 'val' => $stats['completed_recommendations'], 'icon' => 'award', 'link' => route('history.index'), 'linkText' => 'Lihat riwayat'],
                ];
            @endphp
            @foreach ($statCards as $card)
                <div class="bg-white/95 rounded-xl border border-teal-100/80 p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-150">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-medium text-gray-500">{{ $card['label'] }}</p>
                        <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-teal-50 to-teal-100/70 flex items-center justify-center text-[#0D8B8D]">
                            <i data-lucide="{{ $card['icon'] }}" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ $card['val'] }}</p>
                    <a href="{{ $card['link'] }}" class="text-xs font-medium text-[#0D8B8D] hover:text-[#075E60] mt-2 inline-block">{{ $card['linkText'] }} &rarr;</a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Section 2: Kinerja Supplier (KPI) --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-gray-800">Kinerja supplier</h2>
            @if ($activePeriod)
                <span class="text-xs font-medium text-[#0D8B8D] bg-teal-50 px-2.5 py-1 rounded-full border border-teal-100">{{ $activePeriod->name }}</span>
            @endif
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white/95 rounded-xl border border-teal-100/80 p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-500">Ketepatan pengiriman</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $kpi['delivery_accuracy'] }}%</p>
                <div class="w-full h-2 bg-gray-100 rounded-full mt-3 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#075E60] to-[#17A2A4] rounded-full" style="width: {{ min(100, $kpi['delivery_accuracy']) }}%"></div>
                </div>
            </div>
            <div class="bg-white/95 rounded-xl border border-teal-100/80 p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-500">Pemenuhan stok</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $kpi['stock_fulfillment'] }}%</p>
                <div class="w-full h-2 bg-gray-100 rounded-full mt-3 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#075E60] to-[#17A2A4] rounded-full" style="width: {{ min(100, $kpi['stock_fulfillment']) }}%"></div>
                </div>
            </div>
            <div class="bg-white/95 rounded-xl border border-teal-100/80 p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-500">Kualitas rata-rata</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($kpi['avg_quality'], 1, ',', '.') }} / 5</p>
                <div class="w-full h-2 bg-gray-100 rounded-full mt-3 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#075E60] to-[#17A2A4] rounded-full" style="width: {{ min(100, ($kpi['avg_quality'] / 5) * 100) }}%"></div>
                </div>
            </div>
            <div class="bg-white/95 rounded-xl border border-teal-100/80 p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-500">Nilai preferensi (V) tertinggi</p>
                <p class="text-2xl font-bold text-[#0D8B8D] mt-1">{{ number_format($kpi['highest_score'], 4, ',', '.') }}</p>
                <div class="w-full h-2 bg-gray-100 rounded-full mt-3 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#075E60] to-[#17A2A4] rounded-full" style="width: {{ max(0, min(100, (float) $kpi['highest_score'] * 100)) }}%"></div>
                </div>
                <p class="text-[11px] text-gray-400 mt-1.5">{{ $kpi['highest_supplier'] }} &middot; {{ $kpi['highest_order_code'] }}</p>
            </div>
        </div>
    </div>

    {{-- Section 3: Grafik Perbandingan Nilai Preferensi TOPSIS --}}
    <div class="bg-white/95 rounded-xl border border-teal-100/80 p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Perbandingan nilai preferensi TOPSIS supplier</h2>
                @if ($latestCalculation)
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $latestCalculation->order->code }} &middot; {{ $latestCalculation->order->material->name }} &middot; {{ number_format($latestCalculation->order->quantity, 0, ',', '.') }} {{ $latestCalculation->order->unit }}
                    </p>
                @endif
            </div>
            @if ($latestCalculation)
                <a href="{{ route('recommendations.show', $latestCalculation) }}" class="text-xs font-medium text-[#0D8B8D] bg-teal-50 hover:bg-teal-100 border border-teal-100 px-3 py-1.5 rounded-lg transition-colors">
                    Pilih supplier untuk melihat rincian perhitungan &rarr;
                </a>
            @endif
        </div>

        @if ($latestCalculation && $latestCalculation->rankings->count() > 0)
            <div class="space-y-3">
                @foreach ($latestCalculation->rankings as $rank)
                    <div class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-3 text-sm">
                        <div class="flex items-center gap-2 sm:w-56 shrink-0">
                            <span class="w-6 text-xs text-gray-400 font-mono">{{ str_pad($rank->rank, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="truncate {{ $rank->rank === 1 ? 'font-semibold text-gray-900' : 'text-gray-700' }}">
                                {{ $rank->supplier->name }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3 flex-1">
                            <div class="flex-1 bg-gray-100 h-6 rounded-md overflow-hidden">
                                <a href="{{ route('recommendations.supplier', [$latestCalculation, $rank->supplier]) }}"
                                   class="block h-full rounded-md {{ $rank->rank === 1 ? 'bg-gradient-to-r from-[#075E60] to-[#0D8B8D]' : 'bg-gradient-to-r from-[#5BB5B7] to-[#7BCACA]' }} hover:opacity-90 transition-opacity"
                                   style="width: {{ max(0, min(100, (float) $rank->final_score * 100)) }}%"></a>
                            </div>
                            <span class="w-14 text-right font-mono text-xs {{ $rank->rank === 1 ? 'font-bold text-[#075E60]' : 'text-gray-600' }}" title="Nilai preferensi TOPSIS (V)">
                                {{ number_format($rank->final_score, 4, ',', '.') }}
                            </span>
                            <a href="{{ route('recommendations.supplier', [$latestCalculation, $rank->supplier]) }}"
                               class="text-xs font-medium text-[#0D8B8D] hover:underline whitespace-nowrap">
                                Rincian &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between text-[11px] text-gray-400 mt-4 pt-3 border-t border-gray-100">
                <span>Nilai preferensi TOPSIS (V) &middot; skala 0–1</span>
                <span>Diurutkan dari nilai tertinggi</span>
            </div>
        @else
            <p class="text-sm text-gray-500 py-6 text-center">Belum tersedia hasil perhitungan AHP-TOPSIS untuk ditampilkan.</p>
        @endif
    </div>

    {{-- Section 4 & 5: 5 Supplier Terbaik & Status Bobot AHP --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- 5 Supplier Terbaik --}}
        <div class="lg:col-span-2 bg-white/95 rounded-xl border border-teal-100/80 p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">5 supplier dengan nilai preferensi tertinggi</h2>
            @if ($latestCalculation)
                <p class="text-xs text-gray-500 mt-0.5 mb-4">
                    {{ $latestCalculation->order->code }} &middot; {{ $latestCalculation->order->material->name }} &middot; {{ number_format($latestCalculation->order->quantity, 0, ',', '.') }} {{ $latestCalculation->order->unit }}
                </p>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-xs text-gray-500">
                            <th class="py-2 text-left font-medium">Peringkat</th>
                            <th class="py-2 text-left font-medium">Nama supplier</th>
                            <th class="py-2 text-left font-medium">Nilai preferensi (V)</th>
                            <th class="py-2 text-left font-medium">Jenis kain</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @if ($latestCalculation)
                            @foreach ($latestCalculation->rankings->take(5) as $rank)
                                <tr class="hover:bg-teal-50/40 transition-colors">
                                    <td class="py-2.5 {{ $rank->rank === 1 ? 'font-bold text-[#0D8B8D]' : 'text-gray-600' }}">{{ $rank->rank }}</td>
                                    <td class="py-2.5">
                                        <a href="{{ route('recommendations.supplier', [$latestCalculation, $rank->supplier]) }}" class="text-gray-900 hover:text-[#0D8B8D] {{ $rank->rank === 1 ? 'font-semibold' : '' }}">
                                            {{ $rank->supplier->name }}
                                        </a>
                                    </td>
                                    <td class="py-2.5 font-mono text-gray-800">{{ number_format($rank->final_score, 4, ',', '.') }}</td>
                                    <td class="py-2.5 text-gray-600">{{ $latestCalculation->order->material->name }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr><td colspan="4" class="py-4 text-center text-gray-500">Belum ada data ranking.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Status Perhitungan AHP --}}
        <div class="bg-white/95 rounded-xl border border-teal-100/80 p-5 shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Status bobot kriteria AHP</h2>
                @if ($activePeriod)
                    <p class="text-sm font-semibold text-gray-800 mt-3">Bobot tersimpan &middot; {{ $activePeriod->code }}</p>
                    <div class="mt-2 space-y-1 text-xs text-gray-600">
                        <p>5 kriteria penilaian</p>
                        <p>
                            CR {{ number_format($activePeriod->result?->cr ?? 0, 4, ',', '.') }} &middot;
                            <span class="{{ ($activePeriod->result?->is_consistent) ? 'text-emerald-700 font-semibold' : 'text-red-600 font-semibold' }}">
                                {{ ($activePeriod->result?->is_consistent) ? 'Konsisten' : 'Belum Konsisten' }}
                            </span>
                        </p>
                        <p>Bobot AHP digunakan pada matriks normalisasi terbobot TOPSIS (Y).</p>
                        <p>Ambang konsistensi AHP: CR &le; 0,10.</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-600 leading-relaxed">
                        @foreach ($activePeriod->weights as $w)
                            <span>{{ $w->criterion->name }} {{ round($w->weight * 100) }}%</span>@if (!$loop->last) &middot; @endif
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-500 mt-3">Belum ada periode AHP aktif.</p>
                @endif
            </div>

            <a href="{{ route('ahp.index') }}" class="mt-5 block text-center bg-gradient-to-r from-[#0A6E70] to-[#0D8B8D] hover:from-[#075E60] hover:to-[#09696B] text-white font-medium text-xs py-2.5 px-4 rounded-lg transition-all shadow-sm">
                Kelola Bobot AHP &rarr;
            </a>
        </div>
    </div>

    {{-- Section 6: Pesanan Terbaru --}}
    <div class="bg-white/95 rounded-xl border border-teal-100/80 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-gray-900">Pesanan terbaru</h2>
            <a href="{{ route('orders.index') }}" class="text-xs font-medium text-[#0D8B8D] hover:underline">Lihat semua pesanan &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500">
                        <th class="py-2 text-left font-medium">Kode pesanan</th>
                        <th class="py-2 text-left font-medium">Jenis kain</th>
                        <th class="py-2 text-left font-medium">Kebutuhan</th>
                        <th class="py-2 text-left font-medium">Tanggal</th>
                        <th class="py-2 text-left font-medium">Status rekomendasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-teal-50/40 transition-colors">
                            <td class="py-2.5 font-semibold text-gray-900">
                                <a href="{{ route('orders.ranking', $order) }}" class="hover:text-[#0D8B8D]">{{ $order->code }}</a>
                            </td>
                            <td class="py-2.5 text-gray-700">{{ $order->material->name }}</td>
                            <td class="py-2.5 text-gray-700">{{ number_format($order->quantity, 0, ',', '.') }} {{ $order->unit }}</td>
                            <td class="py-2.5 text-gray-600">{{ $order->deadline->translatedFormat('d M Y') }}</td>
                            <td class="py-2.5">
                                @php
                                    $statusLabels = [
                                        'belum_dihitung' => 'Belum dihitung',
                                        'menunggu_penilaian' => 'Menunggu penilaian',
                                        'rekomendasi_selesai' => 'Rekomendasi selesai',
                                        'diputuskan' => 'Keputusan selesai',
                                    ];
                                @endphp
                                <span class="text-xs text-gray-700">{{ $statusLabels[$order->status] ?? $order->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-500">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
