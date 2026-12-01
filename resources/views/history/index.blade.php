@extends('layouts.app')

@section('title', 'Riwayat & Laporan')
@section('breadcrumb', 'Riwayat & Laporan')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Riwayat & Laporan</h1>
        <p class="text-sm text-gray-500 mt-0.5">Arsip hasil perhitungan SPK, rekomendasi supplier, dan keputusan admin.</p>
    </div>

    {{-- Filter Bar --}}
    <form action="{{ route('history.index') }}" method="GET" class="bg-white rounded-lg border border-gray-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Cari Pesanan / Pelanggan</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="PSN-001 atau nama..."
                   class="w-full border border-gray-300 rounded px-3 py-1.5 text-xs">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Periode AHP</label>
            <select name="period_id" class="w-full border border-gray-300 rounded px-3 py-1.5 text-xs bg-white">
                <option value="">Semua Periode</option>
                @foreach ($periods as $p)
                    <option value="{{ $p->id }}" {{ request('period_id') == $p->id ? 'selected' : '' }}>{{ $p->code }} - {{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Status Keputusan</label>
            <select name="status" class="w-full border border-gray-300 rounded px-3 py-1.5 text-xs bg-white">
                <option value="">Semua Status</option>
                <option value="belum_disimpan" {{ request('status') === 'belum_disimpan' ? 'selected' : '' }}>Belum disimpan</option>
                <option value="disimpan" {{ request('status') === 'disimpan' ? 'selected' : '' }}>Disimpan</option>
                <option value="diputuskan" {{ request('status') === 'diputuskan' ? 'selected' : '' }}>Diputuskan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border border-gray-300 rounded px-3 py-1.5 text-xs">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-[#0D8B8D] hover:bg-[#09696B] text-white px-3 py-1.5 rounded text-xs font-medium">Filter</button>
            <a href="{{ route('history.index') }}" class="px-3 py-1.5 border border-gray-300 rounded text-xs text-gray-700 hover:bg-gray-50">Reset</a>
        </div>
    </form>

    {{-- History Table --}}
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500">
                        <th class="px-4 py-3 text-left font-medium">Kode Pesanan</th>
                        <th class="px-4 py-3 text-left font-medium">Pelanggan</th>
                        <th class="px-4 py-3 text-left font-medium">Jenis Bahan</th>
                        <th class="px-4 py-3 text-left font-medium">Periode</th>
                        <th class="px-4 py-3 text-left font-medium">Tanggal Hitung</th>
                        <th class="px-4 py-3 text-left font-medium">Rekomendasi</th>
                        <th class="px-4 py-3 text-right font-medium">Nilai Akhir</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($histories as $calc)
                        @php
                            $top = $calc->rankings->first();
                            $rec = $calc->recommendation;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-semibold text-gray-900">{{ $calc->order->code }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $calc->order->customer_name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $calc->order->material->name }}</td>
                            <td class="px-4 py-3 text-xs font-mono text-gray-600">{{ $calc->ahpPeriod->code }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">{{ $calc->calculated_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 font-medium text-[#0D8B8D]">
                                {{ $rec?->decidedSupplier?->name ?? $rec?->recommendedSupplier?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono font-semibold text-gray-900">
                                {{ $top ? number_format($top->final_score, 4, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($rec?->status === 'diputuskan')
                                    <span class="text-emerald-700 font-semibold">Diputuskan</span>
                                @elseif ($rec?->status === 'disimpan')
                                    <span class="text-[#0D8B8D] font-medium">Disimpan</span>
                                @else
                                    <span class="text-gray-500">Belum disimpan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('history.show', $calc) }}" class="px-2.5 py-1 border border-gray-300 rounded text-xs text-gray-700 hover:bg-gray-50">Detail</a>
                                <a href="{{ route('reports.pdf', $calc) }}" target="_blank" class="px-2.5 py-1 border border-gray-300 rounded text-xs text-red-700 hover:bg-red-50">PDF</a>
                                <a href="{{ route('reports.excel', $calc) }}" class="px-2.5 py-1 border border-gray-300 rounded text-xs text-emerald-700 hover:bg-emerald-50">Excel</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">Belum ada riwayat perhitungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $histories->links() }}</div>
</div>
@endsection
