
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard CatatUang</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fff0f5;
            margin: 0;
            padding: 30px;
            color: #59404b;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        /* HEADER DASHBOARD */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: linear-gradient(135deg, #f9a8c9, #ec78aa);
            padding: 28px;
            border-radius: 20px;
            color: white;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(220, 100, 150, .15);
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .header p {
            margin: 0;
            opacity: .95;
        }

        /* IKON PROFIL */
        .profile-icon {
            width: 50px;
            height: 50px;
            min-width: 50px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 25px;
            overflow: hidden;
            border: 2px solid white;
            transition: .2s;
        }

        .profile-icon:hover {
            transform: scale(1.08);
        }

        .profile-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* MENU */
        .menu {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            text-decoration: none;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .btn-category {
            background: #e879a9;
        }

        .btn-transaction {
            background: #b58acb;
        }

        .btn-pdf {
            background: #d85b91;
        }

        .btn-logout {
            background: #927b87;
        }

        /* FORM DOWNLOAD PDF */
        .pdf-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pdf-form label {
            font-size: 13px;
            color: #59404b;
            font-weight: 500;
        }

        .pdf-form input[type="month"] {
            height: 39px;
            padding: 0 10px;
            border: 1px solid #f1c3d6;
            border-radius: 10px;
            background: white;
            color: #59404b;
            font-family: inherit;
            font-size: 13px;
        }

        .pdf-form .btn-pdf {
            height: 39px;
            padding: 0 17px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e879a9;
            color: white;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .pdf-form .btn-pdf:hover {
            background: #d85b91;
            transform: translateY(-2px);
        }

        /* RINGKASAN KEUANGAN */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 17px;
            box-shadow: 0 4px 12px rgba(180, 100, 130, .08);
            border: 1px solid #fbe0eb;
        }

        .card h3 {
            margin-top: 0;
            color: #a65b7c;
            font-size: 15px;
        }

        .amount {
            font-size: 24px;
            font-weight: bold;
            margin: 12px 0 0;
            color: #59404b;
        }

        .balance-card {
            background: linear-gradient(135deg, #f8b6d0, #e98bb4);
            color: white;
            border: none;
        }

        .balance-card h3,
        .balance-card .amount {
            color: white;
        }

        /* TABEL TRANSAKSI */
        .table-card {
            background: white;
            padding: 23px;
            border-radius: 17px;
            box-shadow: 0 4px 12px rgba(180, 100, 130, .08);
            border: 1px solid #fbe0eb;
        }

        .table-card h3 {
            color: #a65b7c;
            margin-top: 0;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th {
            background: #f4a6c5;
            color: white;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #f8e1eb;
        }

        tr:hover td {
            background: #fff7fa;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #b18b9d;
            font-size: 12px;
            margin-top: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 20px;
            }

            .header h1 {
                font-size: 21px;
            }

            .header p {
                font-size: 12px;
            }

            .profile-icon {
                width: 43px;
                height: 43px;
                min-width: 43px;
            }

            .pdf-form {
                width: 100%;
            }

            .pdf-form input {
                flex: 1;
                min-width: 130px;
            }

            .menu form {
                margin: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER DASHBOARD -->
    <div class="header">

        <div>
            <h1>🌷 Dashboard CatatUang</h1>
            <p>Selamat datang! Yuk, kelola keuanganmu dengan lebih mudah ♡</p>
        </div>

        <a href="{{ route('profile.edit') }}" class="profile-icon">

            @if(auth()->user()->profile_photo_path)
                <img
                    src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                    alt="Profil">
            @else
                👤
            @endif

        </a>

    </div>

    <!-- MENU -->
    <div class="menu">

        <a href="{{ route('categories.index') }}"
           class="btn btn-category">
            📁 Kategori
        </a>

        <a href="{{ route('transactions.index') }}"
           class="btn btn-transaction">
            💰 Transaksi
        </a>

        <!-- DOWNLOAD PDF -->
        <form action="{{ route('reports.pdf') }}"
              method="GET"
              class="pdf-form">

            <label for="periode">Pilih Periode Laporan:</label>

            <input
                type="month"
                name="periode"
                id="periode"
                value="{{ date('Y-m') }}"
                required
            >

            <button type="submit" class="btn btn-pdf">
                📄 Download PDF
            </button>

        </form>

        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-logout">
                🚪 Logout
            </button>
        </form>

    </div>

    <!-- RINGKASAN KEUANGAN -->
    <div class="summary">

        <div class="card balance-card">
            <h3>💗 Total Saldo</h3>

            <p class="amount">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </p>
        </div>

        <div class="card">
            <h3>🌸 Total Pemasukan</h3>

            <p class="amount">
                Rp {{ number_format($income, 0, ',', '.') }}
            </p>
        </div>

        <div class="card">
            <h3>🎀 Total Pengeluaran</h3>

            <p class="amount">
                Rp {{ number_format($expense, 0, ',', '.') }}
            </p>
        </div>

    </div>

    <!-- TRANSAKSI TERBARU -->
    <div class="table-card">

        <h3>🌷 Transaksi Terbaru</h3>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                    <tr>
                        <td>{{ $transaction->title }}</td>

                        <td>
                            {{ $transaction->category->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="3" style="text-align:center;">
                            Belum ada transaksi 🌸
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        Made with ♡ delaa © 2026
    </div>

</div>

</body>
</html>
