```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan CatatUang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #59404b;
        }

        h2 {
            text-align: center;
            color: #c65c88;
        }

        .periode {
            text-align: center;
            margin-bottom: 25px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            padding: 10px;
            border: 1px solid #f1c3d6;
            text-align: center;
        }

        table.transaksi {
            width: 100%;
            border-collapse: collapse;
        }

        table.transaksi th {
            background: #e879a9;
            color: white;
            padding: 10px;
            border: 1px solid #ddd;
        }

        table.transaksi td {
            padding: 8px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

    <h2>Laporan Keuangan CatatUang</h2>

    <p class="periode">
        Periode:
        {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}
    </p>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Pemasukan</strong><br>
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </td>

            <td>
                <strong>Total Pengeluaran</strong><br>
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </td>

            <td>
                <strong>Total Saldo</strong><br>
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <h3>Detail Transaksi</h3>

    <table class="transaksi">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->transaction_date }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>
                        {{ $item->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>
                    <td>
                        Rp {{ number_format($item->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
```