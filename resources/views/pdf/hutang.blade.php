<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>INVOICE</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #f5f5f5; font-weight: bold; }
        tr { background: #fff; }

        .header { width: 100%; margin-bottom: 10px; }
        .header td { border: none; }
        .logo { text-align: left; width: 120px; }
        .logo img { max-width: 170px; height: auto; display: block; margin-left: 0; }
        .info { text-align: left; width: 100%; }
        .info .name { font-size: 18px; font-weight: bold; }
        .info .detail { font-size: 12px; line-height: 1.4; }

        .title { text-align: center; margin: 10px 0; font-size: 16px; font-weight: bold; }
        .total-row td { font-weight: bold; background: #f5f5f5; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    {{-- Header Toko --}}
    <table class="header">
        <tr>
            <td class="logo">
                <img src="{{ public_path('image/logotoko2.png') }}">
            </td>
            <td class="info">
                <div class="name">Kharisma Fotocopy</div>
                <div class="detail">
                    Fotocopy, Laminating, ATK, Jilid <br>
                    Jl. Hos. Cokroaminoto No. 73 Banyuwangi <br>
                    HP: 089 687 036 089
                </div>
            </td>
        </tr>
    </table>
    <hr>

    <div class="title">INVOICE</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
                <tr>
                    <td class="text-center">{{ $i+1 }}</td>
                    <td>
                        @if($row->tanggal_pinjam)
                            {{ \Carbon\Carbon::parse($row->tanggal_pinjam)->translatedFormat('d F Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $row->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $row->kategori}}</td>
                    <td>{{ $row->jumlah ?? 1 }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td>
                        Rp {{ number_format($row->total_bayar,0,',','.') }}
                    </td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="7" class="text-right">TOTAL PEMBAYARAN</td>
                <td class="text-right">Rp {{ number_format($totalBayar,0,',','.') }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
