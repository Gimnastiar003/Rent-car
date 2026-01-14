<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .periode {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #eee;
            text-align: center;
        }

        td {
            vertical-align: middle;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <h2>LAPORAN TRANSAKSI SELESAI</h2>

    <div class="periode">
        @if ($tanggal1 || $tanggal2)
            Periode :
            <strong>
                {{ $tanggal1 ? \Carbon\Carbon::parse($tanggal1)->format('d/m/Y') : '-' }}
            </strong>
            s/d
            <strong>
                {{ $tanggal2 ? \Carbon\Carbon::parse($tanggal2)->format('d/m/Y') : '-' }}
            </strong>
        @else
            Periode : <strong>Semua Data</strong>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Polisi</th>
                <th>Merk</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Lama</th>
                <th class="nowrap">Tanggal Pesan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $i => $data)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="nowrap">{{ $data->mobil?->nopolisi ?? '-' }}</td>
                    <td>{{ $data->mobil?->merk ?? '-' }}</td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td class="text-center">{{ $data->lama }} hari</td>
                    <td class="nowrap text-center">
                        {{ \Carbon\Carbon::parse($data->tanggal_pesan)->format('d/m/Y') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($data->total, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Tidak ada data transaksi
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
