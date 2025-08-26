<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pemasukan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #333; }
        th, td { padding: 6px; text-align: center; }
        h2 { text-align: center; margin-bottom: 5px; }
        thead tr { background-color: #0070C0; color: #fff; }
        tfoot tr { background-color: #F2DD96; font-weight: bold; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body>
    <h2>LAPORAN PEMASUKAN</h2>

    @if(!empty($tanggal_filter[0]) && !empty($tanggal_filter[1]))
        <p style="text-align:center; font-weight:bold;">
            Periode: {{ $tanggal_filter[0] }} s/d {{ $tanggal_filter[1] }}
        </p>
    @else
        <p style="text-align:center; font-weight:bold;">
            Periode: Semua Data
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Total Penjualan</th>
                <th>Total Fotocopy</th>
                <th>Total Pemasukan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->tanggal }}</td>
                <td>Rp {{ number_format($row->total_penjualan,0,',','.') }}</td>
                <td>Rp {{ number_format($row->total_fotocopy,0,',','.') }}</td>
                <td><b>Rp {{ number_format($row->total_pemasukan,0,',','.') }}</b></td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total Keseluruhan</td>
                <td>Rp {{ number_format($total_semua,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y H:i') }}
    </div>
</body>
</html>
