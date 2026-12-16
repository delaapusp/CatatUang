<!DOCTYPE html>
<html>
<head>
     <a href="{{ route('dashboard') }}" class="back-button">
    ← Kembali ke Dashboard
</a>
    <title>Daftar Kategori</title>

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
    background: white;
    padding: 25px;
    border-radius: 17px;
    box-shadow: 0 4px 12px rgba(180, 100, 130, .08);
    border: 1px solid #fbe0eb;
    max-width: 1200px;
    margin: 15px auto;
}

h2 {
    color: #c65c88;
    margin-top: 10px;
    margin-bottom: 15px;
}

.back-button {
    display: inline-block;
    background: #9273bd;
    color: white;
    padding: 10px 16px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 13px;
    margin-bottom: 15px;
    transition: .2s;
}

.back-button:hover {
    background: #7956a8;
}

.btn {
    display: inline-block;
    background: #e879a9;
    color: white;
    text-decoration: none;
    padding: 10px 16px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.btn:hover {
    background: #d85b91;
    transform: translateY(-2px);
}

table {
    width: 100%;
    margin-top: 18px;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 9px;
}

th {
    background: #f4a6c5;
    color: white;
    font-weight: 600;
}

th, td {
    border: 1px solid #f4dce6;
    padding: 12px;
    text-align: left;
}

td {
    background: white;
}

tr:hover td {
    background: #fff7fa;
}

@media (max-width: 600px) {
    body {
        padding: 12px;
    }

    .container {
        padding: 16px;
    }

    table {
        font-size: 13px;
    }
}
.btn-edit {
    background: #9273bd;
    color: white;
    padding: 7px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
}

.btn-delete {
    background: #e879a9;
    color: white;
    padding: 7px 12px;
    border: none;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
}
.action-icon {
    display: inline-block;
    font-size: 18px;
    text-decoration: none;
    margin: 0 5px;
    cursor: pointer;
    border: none;
    background: none;
}

.edit-icon {
    color: #9273bd;
}

.delete-icon {
    color: #e879a9;
}

.action-icon:hover {
    transform: scale(1.2);
}

    </style>
</head>
<body>

<div class="container">

    <h2>Daftar Kategori</h2>

    <a href="{{ route('categories.create') }}" class="btn">
        + Tambah Kategori
    </a>

    <table>
    <tr>
        <th>Nama Kategori</th>
        <th>Jenis</th>
        <th>Aksi</th>
    </tr>

    @forelse($categories as $category)
    <tr>
        <td>{{ $category->name }}</td>
        <td>{{ $category->type }}</td>
        <td>
    <a href="{{ route('categories.edit', $category->id) }}"
       class="action-icon edit-icon">
        ✏️
    </a>

    <form action="{{ route('categories.destroy', $category->id) }}"
          method="POST"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="action-icon delete-icon">
            🗑️
        </button>
    </form>
</td>
    </tr>
    @empty
    <tr>
        <td colspan="3" style="text-align:center;">
            Belum ada kategori.
        </td>
    </tr>
    @endforelse
</table>

</div>

</body>
</html>