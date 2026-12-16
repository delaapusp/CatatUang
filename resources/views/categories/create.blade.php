<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #ffe4ec;
            margin: 0;
            padding: 0;
        }

        .container{
            width: 450px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            color: #e91e63;
            margin-bottom: 25px;
        }

        label{
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        input, select{
            width: 100%;
            padding: 10px;
            border: 1px solid #ffc1d6;
            border-radius: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        input:focus,
        select:focus{
            outline: none;
            border-color: #e91e63;
        }

        .btn{
            width: 100%;
            background: #e91e63;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover{
            background: #d81b60;
        }

        .back{
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #e91e63;
            text-decoration: none;
        }

        .back:hover{
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Kategori</h2>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label>
        <input type="text" name="name" placeholder="Contoh: Gaji, Makan, Transportasi" required>

        <label>Jenis Kategori</label>
        <select name="type" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="income">Pemasukan</option>
            <option value="expense">Pengeluaran</option>
        </select>

        <button type="submit" class="btn">
            Simpan Kategori
        </button>
    </form>

    <a href="{{ route('dashboard') }}" class="back">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
