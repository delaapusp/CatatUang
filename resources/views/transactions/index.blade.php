
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi - CatatUang</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fff0f5;
            margin: 0;
            padding: 25px;
            color: #59404b;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 15px auto;
            background: white;
            padding: 25px;
            border-radius: 17px;
            border: 1px solid #fbe0eb;
            box-shadow: 0 4px 12px rgba(180, 100, 130, .08);
        }

        h2 {
            color: #c65c88;
            margin-top: 20px;
        }

        /* Tombol */
        .back-button {
            display: inline-block;
            background: #9273bd;
            color: white;
            padding: 10px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .back-button:hover {
            background: #7956a8;
        }

        .btn {
            display: inline-block;
            background: #e879a9;
            color: white;
            padding: 11px 17px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn:hover {
            background: #d85b91;
        }

        /* Informasi transaksi */
        .report-info {
            background: #fff5f9;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 12px;
            border: 1px solid #f8d6e4;
        }

        .report-info h3 {
            color: #c65c88;
            margin-top: 0;
        }

        /* Pesan sukses */
        .success-box {
            background: #f0fff4;
            color: #27834b;
            border: 1px solid #c6efd3;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }

        /* Tabel */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            margin-top: 18px;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #e879a9;
            color: white;
            font-weight: 600;
            padding: 13px 10px;
            text-align: left;
        }

        td {
            background: white;
            padding: 13px 10px;
            border-bottom: 1px solid #f4dce6;
            overflow-wrap: anywhere;
        }

        th:nth-child(1) { width: 18%; }
        th:nth-child(2) { width: 17%; }
        th:nth-child(3) { width: 15%; }
        th:nth-child(4) { width: 17%; }
        th:nth-child(5) { width: 17%; }
        th:nth-child(6) { width: 16%; }

        tbody tr:hover td {
            background: #fff7fa;
        }

        /* Tombol Edit dan Hapus */
        .action-column {
            white-space: nowrap;
        }

        .action-column form {
            display: inline-block;
            margin: 0;
        }

        .btn-edit,
        .btn-delete {
            display: inline-block;
            padding: 8px 11px;
            border: none;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
            margin: 2px;
        }

        .btn-edit {
            background: #b58acb;
        }

        .btn-delete {
            background: #e879a9;
        }

        .btn-edit:hover {
            background: #9870b2;
        }

        .btn-delete:hover {
            background: #d85b91;
        }

        .empty-data {
            text-align: center;
            color: #927786;
            padding: 20px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('dashboard') }}" class="back-button">
        ← Kembali ke Dashboard
    </a>

    <h2>Daftar Transaksi 🌸</h2>

    <a href="{{ route('transactions.create') }}" class="btn">
        + Tambah Transaksi
    </a>

    @if(session('success'))
        <div class="success-box">
            {{ session('success') }}
        </div>
    @endif

    <div class="report-info">
        <h3>🌸 Riwayat Transaksi</h3>
        <p>
            Kelola dan lihat seluruh transaksi keuangan
            melalui halaman ini.
        </p>
    </div>

    <!-- Tabel Transaksi -->
    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transactions as $transaction)

                    <tr>
                        <td>
                            {{ $transaction->title }}
                        </td>

                        <td>
                            {{ $transaction->category->name ?? '-' }}
                        </td>

                        <td>
                            @if($transaction->type == 'income')
                                Pemasukan
                            @else
                                Pengeluaran
                            @endif
                        </td>

                        <td>
                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}
                        </td>

                        <td class="action-column">

                            <a href="{{ route('transactions.edit', $transaction->id) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="empty-data">
                            Belum ada transaksi.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div class="pagination">
        {{ $transactions->links() }}
    </div>

</div>

</body>
</html>
