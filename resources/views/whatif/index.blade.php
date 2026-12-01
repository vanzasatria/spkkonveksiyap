@extends('layouts.app')

@section('title', 'What-If Analysis')
@section('breadcrumb', 'What-If Analysis')

@section('content')
<div class="space-y-6"
     x-data="whatIfPage({{ json_encode($initialWeights) }}, {{ json_encode($initialResults) }}, {{ $order?->id ?? 'null' }})">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">What-If Analysis</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
        </div>

        <form action="{{ route('whatif.index') }}" method="GET" class="flex items-center gap-2">
            <select name="order_id" onchange="this.form.submit()" class="bg-white border border-gray-300 rounded-md px-3 py-1.5 text-xs font-medium text-gray-700">
                @foreach ($orders as $o)
                    <option value="{{ $o->id }}" {{ $order && $order->id === $o->id ? 'selected' : '' }}>
                        {{ $o->code }} &middot; {{ $o->material->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if (!$order || !$order->latestCalculation)
        <div class="bg-white rounded-lg border border-gray-200 p-8 text-center text-sm text-gray-500">
            Belum ada pesanan dengan hasil perhitungan TOPSIS untuk disimulasikan.
        </div>
    @else
        {{-- Context Warning Banner --}}
        <div class="bg-teal-50/70 border border-teal-100 rounded-lg p-4">
            <p class="text-sm font-semibold text-gray-900">
                {{ $order->code }} &middot; {{ $order->material->name }} {{ $order->specification }} &middot; {{ number_format($order->quantity, 0, ',', '.') }} {{ $order->unit }} &middot; {{ $order->latestCalculation->rankings->count() }} penawaran sesuai
            </p>
            <p class="text-xs text-gray-600 mt-0.5">
                Simulasi tidak mengubah bobot AHP utama atau rekomendasi tersimpan. Perubahan hanya berlaku pada skenario ini.
            </p>
        </div>

        {{-- Top Grid: 01 Bobot & 02 Skenario --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- 01 Kondisi Awal & Simulasi Bobot --}}
            <div class="bg-white rounded-lg border border-gray-200 p-5 space-y-4">
                <h2 class="text-base font-semibold text-gray-900">01 Kondisi awal & simulasi bobot</h2>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-xs text-gray-500">
                            <th class="py-2 text-left font-medium">Kriteria</th>
                            <th class="py-2 text-center font-medium">AHP awal</th>
                            <th class="py-2 text-center font-medium">Bobot skenario (%)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($criteria as $c)
                            <tr>
                                <td class="py-2.5 text-gray-800">{{ $c->code }} &middot; {{ $c->name }}</td>
                                <td class="py-2.5 text-center font-medium text-gray-600">{{ $initialWeights[$c->code] ?? 0 }}%</td>
                                <td class="py-2.5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button" @click="adjust('{{ $c->code }}', -5)"
                                                class="w-7 h-7 border border-gray-300 rounded bg-white hover:bg-gray-50 text-gray-700 font-semibold">-</button>
                                        <input type="number" x-model.number="weights['{{ $c->code }}']" min="0" max="100"
                                               class="w-14 text-center border border-gray-200 bg-gray-50 rounded py-1 text-sm font-semibold text-gray-900">
                                        <button type="button" @click="adjust('{{ $c->code }}', 5)"
                                                class="w-7 h-7 border border-gray-300 rounded bg-white hover:bg-gray-50 text-gray-700 font-semibold">+</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="flex items-center justify-between text-xs pt-2 border-t border-gray-100">
                    <span :class="totalWeight() === 100 ? 'text-emerald-700 font-semibold' : 'text-red-600 font-semibold'">
                        Total bobot: <span x-text="totalWeight()"></span>% (Harus 100%)
                    </span>
                    <span class="text-gray-400">Setiap bobot dibatasi 0–100%</span>
                </div>
            </div>

            {{-- 02 Pilih Skenario atau Ubah Bobot --}}
            <div class="bg-white rounded-lg border border-gray-200 p-5 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <h2 class="text-base font-semibold text-gray-900">02 Pilih skenario atau ubah bobot</h2>

                    <button type="button" @click="applyScenario('harga', { C1: 60, C2: 10, C3: 10, C4: 10, C5: 10 }, 'Harga Prioritas')"
                            class="w-full text-left px-4 py-3 rounded-md border text-sm font-medium transition-colors"
                            :class="scenarioType === 'harga' ? 'border-[#0D8B8D] bg-teal-50/50 text-[#0D8B8D]' : 'border-gray-200 hover:bg-gray-50 text-gray-800'">
                        Harga Prioritas &middot; harga 60%
                    </button>

                    <button type="button" @click="applyScenario('mendesak', { C1: 20, C2: 10, C3: 35, C4: 25, C5: 10 }, 'Pesanan Mendesak')"
                            class="w-full text-left px-4 py-3 rounded-md border text-sm font-medium transition-colors"
                            :class="scenarioType === 'mendesak' ? 'border-[#0D8B8D] bg-teal-50/50 text-[#0D8B8D]' : 'border-gray-200 hover:bg-gray-50 text-gray-800'">
                        Pesanan Mendesak &middot; pengiriman 35%, stok 25%
                    </button>

                    <button type="button" @click="applyScenario('kualitas', { C1: 10, C2: 50, C3: 20, C4: 10, C5: 10 }, 'Kualitas Prioritas')"
                            class="w-full text-left px-4 py-3 rounded-md border text-sm font-medium transition-colors"
                            :class="scenarioType === 'kualitas' ? 'border-[#0D8B8D] bg-teal-50/50 text-[#0D8B8D]' : 'border-gray-200 hover:bg-gray-50 text-gray-800'">
                        Kualitas Prioritas &middot; kualitas 50%
                    </button>

                    <p class="text-xs text-[#0D8B8D] font-medium pt-1">
                        <span x-text="scenarioLabel"></span> &middot;
                        <span x-text="Object.values(weights).join(' / ')"></span>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="button" @click="resetWeights()" class="px-4 py-2.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50">
                        Reset Bobot
                    </button>
                    <button type="button" @click="runSimulation()" :disabled="totalWeight() !== 100 || loading"
                            class="flex-1 bg-[#0D8B8D] hover:bg-[#09696B] disabled:opacity-50 text-white px-5 py-2.5 rounded-md text-xs font-medium">
                        <span x-text="loading ? 'Menghitung...' : 'Jalankan Simulasi'"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Bottom Grid: 03 Hasil Perbandingan & Nilai Preferensi TOPSIS --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- 03 Hasil Perbandingan --}}
            <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 p-5">
                <h2 class="text-base font-semibold text-gray-900 mb-4">03 Hasil perbandingan</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-xs text-gray-500">
                                <th class="py-2 text-left font-medium">Supplier</th>
                                <th class="py-2 text-center font-medium">Rank awal</th>
                                <th class="py-2 text-center font-medium">Rank baru</th>
                                <th class="py-2 text-right font-medium">Nilai awal</th>
                                <th class="py-2 text-right font-medium">Nilai baru</th>
                                <th class="py-2 text-right font-medium">&Delta; posisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="row in results" :key="row.supplier_id">
                                <tr class="hover:bg-gray-50">
                                    <td class="py-2.5 font-medium text-gray-900" x-text="row.supplier_name"></td>
                                    <td class="py-2.5 text-center text-gray-600" x-text="row.original_rank"></td>
                                    <td class="py-2.5 text-center font-bold text-[#0D8B8D]" x-text="row.simulated_rank"></td>
                                    <td class="py-2.5 text-right font-mono text-gray-600" x-text="Number(row.original_score).toFixed(4).replace('.', ',')"></td>
                                    <td class="py-2.5 text-right font-mono font-semibold text-gray-900" x-text="Number(row.simulated_score).toFixed(4).replace('.', ',')"></td>
                                    <td class="py-2.5 text-right font-semibold"
                                        :class="row.rank_change > 0 ? 'text-emerald-600' : (row.rank_change < 0 ? 'text-red-600' : 'text-gray-400')"
                                        x-text="row.rank_change > 0 ? '+' + row.rank_change : row.rank_change"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <p class="text-[11px] text-gray-400 mt-4">&Delta; positif = naik &middot; &Delta; negatif = turun &middot; 0 = tetap.</p>
            </div>

            {{-- Dual Bar Comparison --}}
            <div class="bg-white rounded-lg border border-gray-200 p-5 flex flex-col justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Nilai preferensi TOPSIS</h2>
                    <p class="text-xs text-gray-500 mt-0.5 mb-4">Abu-abu: awal &middot; Biru: sesudah</p>
                    <div class="space-y-3">
                        <template x-for="row in results" :key="'bar-' + row.supplier_id">
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-700 truncate" x-text="row.supplier_name"></p>
                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-gray-300 h-full rounded-full" :style="'width:' + (row.original_score * 100) + '%'"></div>
                                </div>
                                <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                                    <div class="bg-[#0D8B8D] h-full rounded-full transition-all duration-300" :style="'width:' + (row.simulated_score * 100) + '%'"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Explicit Save Form --}}
                <form action="{{ route('whatif.save') }}" method="POST" class="pt-4 mt-4 border-t border-gray-100">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <input type="hidden" name="scenario_type" :value="scenarioType">
                    <input type="hidden" name="name" :value="scenarioLabel">
                    <template x-for="(val, code) in weights" :key="'h-' + code">
                        <input type="hidden" :name="`weights[${code}]`" :value="val">
                    </template>
                    <button type="submit" :disabled="totalWeight() !== 100"
                            class="w-full px-3 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-md text-xs font-medium">
                        Simpan Skenario Simulasi
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function whatIfPage(initialWeights, initialResults, orderId) {
    return {
        orderId: orderId,
        originalWeights: { ...initialWeights },
        weights: { ...initialWeights },
        results: initialResults,
        scenarioType: 'custom',
        scenarioLabel: 'Bobot Awal AHP',
        loading: false,

        totalWeight() {
            return Object.values(this.weights).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
        },

        adjust(code, delta) {
            const next = (parseInt(this.weights[code]) || 0) + delta;
            if (next < 0 || next > 100) return;
            this.weights[code] = next;
            this.scenarioType = 'custom';
            this.scenarioLabel = 'Skenario Kustom';
        },

        applyScenario(type, preset, label) {
            this.weights = { ...preset };
            this.scenarioType = type;
            this.scenarioLabel = label;
            this.runSimulation();
        },

        resetWeights() {
            this.weights = { ...this.originalWeights };
            this.scenarioType = 'custom';
            this.scenarioLabel = 'Bobot Awal AHP';
            this.runSimulation();
        },

        async runSimulation() {
            if (this.totalWeight() !== 100 || !this.orderId) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('whatif.simulate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        order_id: this.orderId,
                        weights: this.weights,
                        scenario_type: this.scenarioType
                    })
                });
                const data = await res.json();
                if (data.status === 'ok') {
                    this.results = data.results;
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endpush
@endsection
