@extends('layouts.app')

@section('title', 'Perhitungan AHP')
@section('breadcrumb', 'Perhitungan AHP')

@section('content')
<div class="space-y-6"
     x-data="ahpPage({{ json_encode($matrix) }}, {{ json_encode($criteria->pluck('name', 'code')) }})"
     x-init="calculate()">

    {{-- Header & Period Controls --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Perhitungan AHP</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pemilihan supplier bahan baku kain &middot; Metode AHP-TOPSIS</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Period Selector --}}
            <form action="{{ route('ahp.index') }}" method="GET" class="flex items-center gap-2">
                <select name="period_id" onchange="this.form.submit()" class="bg-white border border-gray-300 rounded-md px-3 py-1.5 text-xs font-medium text-gray-700">
                    @foreach ($periods as $p)
                        <option value="{{ $p->id }}" {{ $currentPeriod && $currentPeriod->id === $p->id ? 'selected' : '' }}>
                            {{ $p->code }} - {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if ($currentPeriod && !$currentPeriod->is_active)
                <form action="{{ route('ahp.periods.activate', $currentPeriod) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-medium">
                        Aktifkan Periode Ini
                    </button>
                </form>
            @endif

            <button @click="showPeriodModal = true" class="px-3 py-1.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-md text-xs font-medium">
                + Periode Baru
            </button>
        </div>
    </div>

    {{-- Saaty Scale Info Banner --}}
    <div class="bg-teal-50/70 border border-teal-100 rounded-lg p-4">
        <p class="text-sm font-semibold text-gray-900">
            C1 Harga &middot; C2 Kualitas &middot; C3 Ketepatan pengiriman &middot; C4 Ketersediaan stok &middot; C5 Pelayanan
        </p>
        <p class="text-xs text-gray-600 mt-1">
            Skala Saaty 1–9: 1 setara, 3 cukup, 5 kuat, 7 sangat kuat, 9 mutlak; 2/4/6/8 nilai antara. Resiprokal dihitung otomatis.
        </p>
    </div>

    <form action="{{ route('ahp.save') }}" method="POST">
        @csrf
        <input type="hidden" name="period_id" value="{{ $currentPeriod?->id }}">

        {{-- Top Grid: 01 Matriks & 02 Normalisasi --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- 01 Matriks Perbandingan Berpasangan --}}
            <div class="bg-white rounded-lg border border-gray-200 p-5">
                <h2 class="text-base font-semibold text-gray-900 mb-4">01 Matriks perbandingan berpasangan</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="text-gray-500 border-b border-gray-200">
                                <th class="py-2 text-left font-medium">Kriteria</th>
                                @foreach ($criteria as $c)
                                    <th class="py-2 text-center font-medium">{{ $c->code }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($criteria as $i => $critI)
                                <tr>
                                    <td class="py-2.5 font-semibold text-gray-800">{{ $critI->code }}</td>
                                    @foreach ($criteria as $j => $critJ)
                                        <td class="py-1.5 px-1 text-center">
                                            @if ($i === $j)
                                                <input type="hidden" name="matrix[{{ $i }}][{{ $j }}]" value="1">
                                                <div class="bg-gray-50 border border-gray-200 rounded py-1.5 text-gray-700 font-semibold">1</div>
                                            @elseif ($i < $j)
                                                <input type="number" step="0.01" min="0.11" max="9"
                                                       name="matrix[{{ $i }}][{{ $j }}]"
                                                       x-model.number="matrix[{{ $i }}][{{ $j }}]"
                                                       @input="setReciprocal({{ $i }}, {{ $j }}); calculate()"
                                                       class="w-full bg-white border border-gray-300 rounded py-1.5 px-1 text-center font-medium text-gray-900 focus:ring-1 focus:ring-[#0D8B8D] focus:outline-none">
                                            @else
                                                <input type="hidden" name="matrix[{{ $i }}][{{ $j }}]" :value="matrix[{{ $i }}][{{ $j }}]">
                                                <div class="bg-gray-50 border border-gray-200 rounded py-1.5 text-gray-500"
                                                     x-text="formatFraction(matrix[{{ $i }}][{{ $j }}])"></div>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-semibold text-gray-800">
                                <td class="py-2">&Sigma;</td>
                                @foreach ($criteria as $j => $c)
                                    <td class="py-2 text-center" x-text="formatDec(colSums[{{ $j }}], 2)"></td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 02 Normalisasi per Kolom --}}
            <div class="bg-white rounded-lg border border-gray-200 p-5">
                <h2 class="text-base font-semibold text-gray-900 mb-4">02 Normalisasi per kolom</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="text-gray-500 border-b border-gray-200">
                                <th class="py-2 text-left font-medium">Kriteria</th>
                                @foreach ($criteria as $c)
                                    <th class="py-2 text-center font-medium">{{ $c->code }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($criteria as $i => $critI)
                                <tr>
                                    <td class="py-2.5 font-semibold text-gray-800">{{ $critI->code }}</td>
                                    @foreach ($criteria as $j => $critJ)
                                        <td class="py-1.5 px-1 text-center">
                                            <input type="number" step="0.001" min="0" max="1" readonly
                                                   x-model.number="normalized[{{ $i }}][{{ $j }}]"
                                                   class="w-full bg-gray-50 border border-gray-200 rounded py-1.5 px-1 text-center text-gray-700 font-mono cursor-default focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-semibold text-gray-800">
                                <td class="py-2">&Sigma;</td>
                                @foreach ($criteria as $j => $c)
                                    <td class="py-2 text-center font-mono" x-text="formatDec(normColSum({{ $j }}), 3)"></td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="text-[11px] text-gray-400 mt-3">r<sub>ij</sub> = a<sub>ij</sub> / &Sigma; a<sub>ij</sub>; setiap jumlah kolom = 1</p>
            </div>
        </div>

        {{-- Bottom Grid: 03 Bobot Prioritas & 04 Uji Konsistensi --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- 03 Bobot Prioritas Kriteria --}}
            <div class="bg-white rounded-lg border border-gray-200 p-5">
                <h2 class="text-base font-semibold text-gray-900 mb-4">03 Bobot prioritas kriteria</h2>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-xs text-gray-500">
                            <th class="py-2 text-left font-medium">Kriteria</th>
                            <th class="py-2 text-right font-medium">Rata-rata baris</th>
                            <th class="py-2 text-right font-medium">Bobot</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($criteria as $i => $crit)
                            <tr>
                                <td class="py-2.5 text-gray-800">{{ $crit->code }} &middot; {{ $crit->name }}</td>
                                <td class="py-1.5 text-right">
                                    <input type="number" step="0.001" min="0" max="1" readonly
                                           x-model.number="weights[{{ $i }}]"
                                           class="w-20 bg-gray-50 border border-gray-200 rounded py-1 px-2 text-right font-mono text-gray-700 cursor-default focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                </td>
                                <td class="py-2.5 text-right font-semibold text-gray-900" x-text="Math.round((weights[{{ $i }}] ?? 0) * 100) + '%'"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="text-xs font-medium text-[#0D8B8D] mt-4">
                    Total bobot = <span x-text="formatDec(weights.reduce((a, b) => a + (parseFloat(b) || 0), 0), 3)"></span> atau <span x-text="Math.round(weights.reduce((a, b) => a + (parseFloat(b) || 0), 0) * 100)"></span>%
                </p>
            </div>

            {{-- 04 Uji Konsistensi --}}
            <div class="bg-white rounded-lg border border-gray-200 p-5 flex flex-col justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-900 mb-4">04 Uji konsistensi</h2>
                    <div class="space-y-1.5 text-xs text-gray-700 font-mono">
                        <p>&lambda; maks = <span x-text="formatDec(lambdaMax, 4)"></span> &middot; n = 5 &middot; RI = 1,12</p>
                        <p>CI = (&lambda; maks &minus; n) / (n &minus; 1) = <span x-text="formatDec(ci, 4)"></span></p>
                        <p>CR = CI / RI = <span x-text="formatDec(cr, 4)"></span></p>
                    </div>

                    <div class="mt-4 p-3.5 rounded-md border text-sm font-semibold"
                         :class="isConsistent ? 'bg-teal-50/70 border-teal-200 text-[#0D8B8D]' : 'bg-red-50 border-red-200 text-red-700'">
                        <span x-text="isConsistent ? 'KONSISTEN' : 'TIDAK KONSISTEN'"></span> &middot;
                        CR <span x-text="formatDec(cr, 4)"></span>
                        <span x-text="isConsistent ? '≤ 0,10' : '> 0,10'"></span>
                    </div>
                </div>

                <p class="text-xs text-gray-500 mt-4">
                    Bobot boleh digunakan untuk TOPSIS. Jika CR &gt; 0,10, revisi perbandingan; simpan bobot dinonaktifkan sampai konsisten.
                </p>
            </div>
        </div>

        {{-- Action Footer --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
            <p class="text-xs text-gray-500">
                Periode terpilih: <strong class="text-gray-800">{{ $currentPeriod?->code }} ({{ $currentPeriod?->name }})</strong>
            </p>
            <div class="flex items-center gap-3">
                <span x-show="calcNotice" x-text="calcNotice" class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded"></span>
                <button type="button" @click="calculate(); calcNotice = 'Perhitungan AHP diperbarui!'; setTimeout(() => calcNotice = '', 2500)" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-md text-sm font-medium">
                    Hitung AHP
                </button>
                <button type="submit"
                        :disabled="!isConsistent"
                        :class="!isConsistent ? 'opacity-50 cursor-not-allowed' : 'hover:bg-[#09696B]'"
                        class="px-5 py-2 bg-[#0D8B8D] text-white rounded-md text-sm font-medium transition-colors">
                    Simpan Bobot
                </button>
            </div>
        </div>
    </form>

    {{-- Modal New Period --}}
    <div x-show="showPeriodModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6 space-y-4" @click.away="showPeriodModal = false">
            <h3 class="text-lg font-semibold text-gray-900">Tambah Periode AHP Baru</h3>
            <form action="{{ route('ahp.periods.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kode Periode</label>
                    <input type="text" name="code" placeholder="AHP-02" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Periode</label>
                    <input type="text" name="name" placeholder="Periode Desember 2026" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Bulan</label>
                        <input type="number" name="period_month" min="1" max="12" value="12" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Tahun</label>
                        <input type="number" name="period_year" min="2024" max="2035" value="2026" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showPeriodModal = false" class="px-4 py-2 border border-gray-300 rounded text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#0D8B8D] text-white rounded text-sm font-medium">Buat Periode</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function ahpPage(initialMatrix, criteriaMap) {
    return {
        showPeriodModal: false,
        calcNotice: '',
        matrix: initialMatrix.length ? initialMatrix : [
            [1, 2, 2, 4, 4],
            [0.5, 1, 1, 2, 2],
            [0.5, 1, 1, 2, 2],
            [0.25, 0.5, 0.5, 1, 1],
            [0.25, 0.5, 0.5, 1, 1]
        ],
        colSums: [0, 0, 0, 0, 0],
        normalized: [],
        weights: [0, 0, 0, 0, 0],
        lambdaMax: 5,
        ci: 0,
        ri: 1.12,
        cr: 0,
        isConsistent: true,

        setReciprocal(i, j) {
            const val = parseFloat(this.matrix[i][j]) || 1;
            this.matrix[j][i] = parseFloat((1 / val).toFixed(4));
        },

        calculate() {
            const n = 5;
            this.colSums = [0, 0, 0, 0, 0];
            for (let j = 0; j < n; j++) {
                for (let i = 0; i < n; i++) {
                    this.colSums[j] += parseFloat(this.matrix[i][j]) || 0;
                }
            }

            this.normalized = [];
            this.weights = [];
            for (let i = 0; i < n; i++) {
                this.normalized[i] = [];
                let rowSum = 0;
                for (let j = 0; j < n; j++) {
                    const val = this.colSums[j] > 0 ? (parseFloat(this.matrix[i][j]) / this.colSums[j]) : 0;
                    this.normalized[i][j] = val;
                    rowSum += val;
                }
                this.weights[i] = rowSum / n;
            }

            let lambdaSum = 0;
            for (let i = 0; i < n; i++) {
                let weightedSum = 0;
                for (let j = 0; j < n; j++) {
                    weightedSum += parseFloat(this.matrix[i][j]) * this.weights[j];
                }
                lambdaSum += this.weights[i] > 0 ? (weightedSum / this.weights[i]) : 0;
            }

            this.lambdaMax = lambdaSum / n;
            this.ci = (this.lambdaMax - n) / (n - 1);
            this.cr = this.ci / this.ri;
            this.isConsistent = this.cr <= 0.10;
        },

        recalcFromNormalized() {
            const n = 5;
            for (let i = 0; i < n; i++) {
                let rowSum = 0;
                for (let j = 0; j < n; j++) {
                    rowSum += parseFloat(this.normalized[i][j]) || 0;
                }
                this.weights[i] = parseFloat((rowSum / n).toFixed(4));
            }
            this.recalcConsistency();
        },

        recalcConsistency() {
            const n = 5;
            let lambdaSum = 0;
            for (let i = 0; i < n; i++) {
                let weightedSum = 0;
                for (let j = 0; j < n; j++) {
                    weightedSum += (parseFloat(this.matrix[i][j]) || 0) * (parseFloat(this.weights[j]) || 0);
                }
                const w = parseFloat(this.weights[i]) || 0;
                lambdaSum += w > 0 ? (weightedSum / w) : 0;
            }
            this.lambdaMax = lambdaSum / n;
            this.ci = (this.lambdaMax - n) / (n - 1);
            this.cr = this.ci / this.ri;
            this.isConsistent = this.cr <= 0.10;
        },

        normColSum(j) {
            let sum = 0;
            for (let i = 0; i < 5; i++) {
                sum += parseFloat(this.normalized[i]?.[j]) || 0;
            }
            return sum;
        },

        formatDec(val, dec) {
            return Number(val || 0).toFixed(dec).replace('.', ',');
        },

        formatFraction(val) {
            const v = parseFloat(val);
            if (Math.abs(v - 0.5) < 0.01) return '1/2';
            if (Math.abs(v - 0.3333) < 0.01) return '1/3';
            if (Math.abs(v - 0.25) < 0.01) return '1/4';
            if (Math.abs(v - 0.2) < 0.01) return '1/5';
            if (Math.abs(v - 0.1667) < 0.01) return '1/6';
            if (Math.abs(v - 0.1429) < 0.01) return '1/7';
            if (Math.abs(v - 0.125) < 0.01) return '1/8';
            if (Math.abs(v - 0.1111) < 0.01) return '1/9';
            return v.toFixed(2).replace('.', ',');
        }
    }
}
</script>
@endpush
@endsection
