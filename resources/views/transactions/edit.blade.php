
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - CatatUang</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fff0f5;
            padding: 25px;
            color: #59404b;
        }

        .container {
            max-width: 600px;
            margin: 25px auto;
            background: white;
            padding: 25px;
            border-radius: 17px;
            box-shadow: 0 4px 12px rgba(180,100,130,.08);
            border: 1px solid #fbe0eb;
        }

        h2 {
            color: #c65c88;
        }

        label {
            display: block;
            margin: 14px 0 7px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #f1c3d6;
            border-radius: 8px;
            background: #fff9fb;
            font-size: 14px;
        }

        button, .back-button {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            margin-top: 18px;
            font-weight: 600;
        }

        button {
            background: #e879a9;
        }

        .back-button {
            background: #9273bd;
        }

        .error {
            color: #c2415d;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('transactions.index') }}" class="back-button">
        ← Kembali
    </a>

    <h2>🌷 Edit Transaksi</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('transactions.update', $transaction->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Judul Transaksi</label>
        <input type="text"
               name="title"
               value="{{ old('title', $transaction->title) }}"
               required>

        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">Pilih Kategori</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Jenis Transaksi</label>
        <select name="type" required>
            <option value="income"
                {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>
                Pemasukan
            </option>

            <option value="expense"
                {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>
                Pengeluaran
            </option>
        </select>

        <label>Jumlah (Rp)</label>
        <input type="number"
               name="amount"
               min="1"
               value="{{ old('amount', $transaction->amount) }}"
               required>

        <label>Tanggal Transaksi</label>
        <input type="date"
               name="transaction_date"
               value="{{ old('transaction_date', \Carbon\Carbon::parse($transaction->transaction_date)->format('Y-m-d')) }}"
               required>

        <label>Deskripsi</label>
        <textarea name="description" rows="3">{{ old('description', $transaction->description) }}</textarea>

        <button type="submit">Simpan Perubahan ♡</button>

    </form>

</div>

</body>
</html>
