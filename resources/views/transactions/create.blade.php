
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - CatatUang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f3ff;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #ddd;
        }

        h2 {
            color: #6d28d9;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            background: #6d28d9;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .back {
            color: #6d28d9;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('transactions.index') }}" class="back">
        ← Kembali
    </a>

    <h2>Tambah Transaksi</h2>
    <p>Catat pemasukan atau pengeluaran keuangan Anda.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        <label>Nama Transaksi</label>
        <input type="text" name="title"
               value="{{ old('title') }}" required>

        <label>Jenis Transaksi</label>
        <select name="type" required>
            <option value="">Pilih Jenis</option>
            <option value="income">Pemasukan</option>
            <option value="expense">Pengeluaran</option>
        </select>

        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">Pilih Kategori</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Nominal (Rp)</label>
        <input type="number" name="amount"
               min="1" value="{{ old('amount') }}" required>

        <label>Tanggal Transaksi</label>
        <input type="date" name="transaction_date"
               value="{{ old('transaction_date') }}" required>

        <label>Keterangan</label>
        <textarea name="description" rows="3">{{ old('description') }}</textarea>

        <button type="submit">Simpan Transaksi</button>

    </form>

</div>

</body>
</html>
