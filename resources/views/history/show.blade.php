@extends('layouts.app')

@section('title', 'Detail Riwayat ' . $calculation->order->code)
@section('breadcrumb', 'Riwayat & Laporan / Detail')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Riwayat: {{ $calculation->order->code }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $calculation->order->customer_name }} &middot; {{ $calculation->order->material->name }} &middot; Periode {{ $calculation->ahpPeriod->code }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.pdf', $calculation) }}" target="_blank" class="px-3.5 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium text-red-700 hover:bg-red-50">
                Cetak PDF
            </a>
            <a href="{{ route('reports.excel', $calculation) }}" class="px-3.5 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium text-emerald-700 hover:bg-emerald-50">
                Export Excel
            </a>
            <a href="{{ route('history.index') }}" class="px-3.5 py-2 bg-[#0D8B8D] text-white rounded-md text-xs font-medium hover:bg-[#09696B]">
                &larr; Kembali
            </a>
        </div>
    </div>

    {{-- Summary Decision --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-lg border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-800 mb-2">Informasi Pesanan</h2>
            <div class="text-xs text-gray-600 space-y-1">
                <p>Kode: <strong>{{ $calculation->order->code }}</strong></p>
                <p>Pelanggan: <strong>{{ $calculation->order->customer_name }}</strong></p>
                <p>Bahan: <strong>{{ $calculation->order->material->name }} ({{ $calculation->order->specification }})</strong></p>
                <p>Kebutuhan: <strong>{{ number_format($calculation->order->quantity, 0, ',', '.') }} {{ $calculation->order->unit }}</strong></p>
                <p>Deadline: <strong>{{ $calculation->order->deadline->format('d/m/Y') }}</strong></p>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-800 mb-2">Rekomendasi & Keputusan Akhir</h2>
            <div class="text-xs text-gray-600 space-y-1">
                <p>Rekomendasi Sistem: <strong class="text-[#0D8B8D]">{{ $calculation->recommendation?->recommendedSupplier?->name ?? '-' }}</strong></p>
                <p>Keputusan Admin: <strong class="text-emerald-700">{{ $calculation->recommendation?->decidedSupplier?->name ?? 'Belum diputuskan' }}</strong></p>
                <p>Metode & Periode: <strong>{{ $calculation->method }} ({{ $calculation->ahpPeriod->code }}, CR {{ number_format($calculation->ahp_cr_snapshot, 4, ',', '.') }})</strong></p>
                <p>Tanggal Hitung: <strong>{{ $calculation->calculated_at?->format('d/m/Y H:i') }}</strong></p>
            </div>
        </div>
    </div>

    {{-- Full Rankings --}}
    <div class="bg-white rounded-lg border border-gray-200 p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Hasil Perangkingan Supplier</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500">
                        <th class="py-2 text-left">Peringkat</th>
                        <th class="py-2 text-left">Supplier</th>
                        <th class="py-2 text-left">Kota</th>
                        <th class="py-2 text-right">Nilai TOPSIS</th>
                        <th class="py-2 text-right">Selisih dari Terbaik</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($calculation->rankings as $rank)
                        <tr>
                            <td class="py-2.5 font-bold">{{ $rank->rank }}</td>
                            <td class="py-2.5 font-medium text-gray-900">{{ $rank->supplier->name }}</td>
                            <td class="py-2.5 text-gray-600">{{ $rank->supplier->city }}</td>
                            <td class="py-2.5 text-right font-mono font-semibold">{{ number_format($rank->final_score, 4, ',', '.') }}</td>
                            <td class="py-2.5 text-right font-mono text-gray-500">{{ number_format($rank->distance_from_best, 4, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
