<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>
<body>

    <h2>LAPORAN KEUANGAN PRIBADI</h2>
    <p>FinTrack – Sistem Manajemen Keuangan Pribadi</p>

    <p>
        Periode: {{ request('start_date') }}
        sampai {{ request('end_date') }}
    </p>

    <h3>Ringkasan Keuangan</h3>

    <p>Total Pemasukan:
        Rp {{ number_format($income, 0, ',', '.') }}
    </p>

    <p>Total Pengeluaran:
        Rp {{ number_format($expense, 0, ',', '.') }}
    </p>

    <p>Saldo Akhir:
        Rp {{ number_format($balance, 0, ',', '.') }}
    </p>

    <h3>Rincian Transaksi</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Transaksi</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Nominal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($transactions as $index => $transaction)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $transaction->transaction_date->format('d-m-Y') }}</td>
                <td>{{ $transaction->title }}</td>
                <td>{{ $transaction->category->name }}</td>
                <td>{{ $transaction->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                <td>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p>Dokumen dibuat secara otomatis melalui FinTrack.</p>

<form action="{{ route('reports.pdf') }}" method="GET">

    <input type="date"
           name="start_date"
           required>

    <input type="date"
           name="end_date"
           required>

    <button type="submit"
        class="rounded-lg bg-purple-600 px-4 py-2 text-white">
        Download PDF
    </button>

</form>
</body>
</html>