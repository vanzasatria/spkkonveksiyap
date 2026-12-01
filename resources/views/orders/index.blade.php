@extends('layouts.app')

@section('title', 'Pesanan & Perangkingan TOPSIS')
@section('breadcrumb', 'Pesanan & Perangkingan TOPSIS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pesanan & Perangkingan TOPSIS</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
        </div>
        <a href="{{ route('orders.create') }}" class="bg-[#0D8B8D] hover:bg-[#09696B] text-white px-4 py-2 rounded-md text-sm font-medium">
            + Buat Pesanan Baru
        </a>
    </div>

    {{-- Tabs matching wireframe --}}
    <div class="flex gap-2 border-b border-gray-200">
        <a href="{{ route('orders.index') }}" class="px-4 py-2 text-sm font-semibold text-[#0D8B8D] border-b-2 border-[#0D8B8D]">
            Pesanan & Ranking
        </a>
        <a href="{{ route('history.index') }}" class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">
            Riwayat & Laporan
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500">
                        <th class="px-4 py-3 text-left font-medium">Kode Pesanan</th>
                        <th class="px-4 py-3 text-left font-medium">Pelanggan</th>
                        <th class="px-4 py-3 text-left font-medium">Jenis Kain</th>
                        <th class="px-4 py-3 text-left font-medium">Kebutuhan</th>
                        <th class="px-4 py-3 text-left font-medium">Deadline</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->code }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $order->customer_name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->material->name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ number_format($order->quantity, 0, ',', '.') }} {{ $order->unit }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $order->deadline->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-xs">{{ ucwords(str_replace('_', ' ', $order->status)) }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('orders.ranking', $order) }}" class="px-3 py-1.5 bg-[#0D8B8D] text-white rounded text-xs font-medium hover:bg-[#09696B]">
                                    Ranking TOPSIS &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $orders->links() }}</div>
</div>
@endsection
