<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penghasilan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #333; }
        th, td { padding: 6px; text-align: center; }
        h2 { text-align: center; margin-bottom: 5px; }
        thead tr { background-color: #a50000; color: #fff; }
        tfoot tr { background-color: #eeff00; font-weight: bold; }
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
    <h2>LAPORAN PENGHASILAN</h2>

    {{-- Periode filter --}}
    @if($start && $end)
        <p style="text-align:center; font-weight:bold;">
            Periode: {{ $start }} s/d {{ $end }}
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
                <th>Total Pemasukan</th>
                <th>Total Pengeluaran</th>
                <th>Laba</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemasukanData as $p)
                @php
                    $pengeluaran = $pengeluaranData->firstWhere('tanggal', $p->tanggal);
                    $totalPengeluaranHarian = $pengeluaran ? $pengeluaran->total_pengeluaran : 0;
                    $labaHarian = $p->total_pemasukan - $totalPengeluaranHarian;
                @endphp
                <tr>
                    <td>{{ $p->tanggal }}</td>
                    <td>Rp {{ number_format($p->total_pemasukan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($totalPengeluaranHarian, 0, ',', '.') }}</td>
                    <td><b>Rp {{ number_format($labaHarian, 0, ',', '.') }}</b></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>Total Keseluruhan</td>
                <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($laba, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y H:i') }}
    </div>
</body>
</html>
