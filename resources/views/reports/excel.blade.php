<table>
    <thead>
        <tr>
            <th colspan="5">LAPORAN SPK PEMILIHAN SUPPLIER - YAP KONVEKSI</th>
        </tr>
        <tr>
            <th>Kode Pesanan</th>
            <td>{{ $calculation->order->code }}</td>
            <th>Pelanggan</th>
            <td colspan="2">{{ $calculation->order->customer_name }}</td>
        </tr>
        <tr>
            <th>Jenis Bahan</th>
            <td>{{ $calculation->order->material->name }}</td>
            <th>Periode AHP</th>
            <td colspan="2">{{ $calculation->ahpPeriod->code }} (CR: {{ $calculation->ahp_cr_snapshot }})</td>
        </tr>
        <tr><th colspan="5"></th></tr>
        <tr>
            <th>Peringkat</th>
            <th>Kode Supplier</th>
            <th>Nama Supplier</th>
            <th>Kota</th>
            <th>Nilai Akhir TOPSIS</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($calculation->rankings as $r)
            <tr>
                <td>{{ $r->rank }}</td>
                <td>{{ $r->supplier->code }}</td>
                <td>{{ $r->supplier->name }}</td>
                <td>{{ $r->supplier->city }}</td>
                <td>{{ $r->final_score }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
