<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SPK {{ $calculation->order->code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; line-height: 1.4; }
        h1 { font-size: 16px; color: #0D8B8D; margin: 0 0 4px 0; }
        h2 { font-size: 13px; color: #0D8B8D; border-bottom: 1px solid #E5E7EB; padding-bottom: 4px; margin-top: 16px; }
        .meta { font-size: 10px; color: #6B7280; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #D1D5DB; padding: 6px 8px; text-align: left; }
        th { background-color: #F3F4F6; font-weight: bold; font-size: 10px; }
        .text-right { text-align: right; }
        .box { background-color: #EFFAFA; border: 1px solid #B3E5E6; padding: 10px; margin-top: 12px; }
    </style>
</head>
<body>
    <h1>LAPORAN HASIL KEPUTUSAN PEMILIHAN SUPPLIER</h1>
    <div class="meta">YAP KONVEKSI &middot; Metode {{ $calculation->method }} &middot; Dicetak pada {{ now()->format('d/m/Y H:i') }}</div>

    <h2>1. Informasi Pesanan</h2>
    <table>
        <tr><th width="25%">Kode Pesanan</th><td>{{ $calculation->order->code }}</td><th width="25%">Pelanggan</th><td>{{ $calculation->order->customer_name }}</td></tr>
        <tr><th>Jenis Bahan Kain</th><td>{{ $calculation->order->material->name }}</td><th>Spesifikasi</th><td>{{ $calculation->order->specification ?: '-' }}</td></tr>
        <tr><th>Kebutuhan</th><td>{{ number_format($calculation->order->quantity, 0, ',', '.') }} {{ $calculation->order->unit }}</td><th>Deadline</th><td>{{ $calculation->order->deadline->format('d/m/Y') }}</td></tr>
    </table>

    <h2>2. Kriteria & Bobot AHP ({{ $calculation->ahpPeriod->code }})</h2>
    <table>
        <thead>
            <tr><th>Kode</th><th>Kriteria</th><th>Atribut</th><th class="text-right">Bobot</th></tr>
        </thead>
        <tbody>
            @php $weights = $calculation->weights_snapshot ?? []; @endphp
            @foreach ($criteria as $c)
                <tr>
                    <td>{{ $c->code }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ ucfirst($c->attribute) }}</td>
                    <td class="text-right">{{ round(($weights[$c->code] ?? 0) * 100) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p style="font-size:10px;">Consistency Ratio (CR): {{ number_format($calculation->ahp_cr_snapshot, 4, ',', '.') }} (Konsisten &le; 0,10)</p>

    <h2>3. Matriks Penilaian & Hasil Akhir TOPSIS</h2>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Nama Supplier</th>
                <th>Kota</th>
                <th class="text-right">Nilai Akhir TOPSIS</th>
                <th class="text-right">Selisih Terbaik</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($calculation->rankings as $r)
                <tr>
                    <td>{{ $r->rank }}</td>
                    <td>{{ $r->supplier->name }}</td>
                    <td>{{ $r->supplier->city }}</td>
                    <td class="text-right">{{ number_format($r->final_score, 4, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($r->distance_from_best, 4, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="box">
        <strong>Rekomendasi Sistem:</strong> {{ $calculation->recommendation?->recommendedSupplier?->name ?? '-' }}<br>
        <strong>Keputusan Akhir Admin:</strong> {{ $calculation->recommendation?->decidedSupplier?->name ?? 'Belum diputuskan' }}
    </div>
</body>
</html>
