<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | CatatUang</title>

    <style>
        * * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #fff0f5;
    min-height: 100vh;
    color: #4a3540;
}

/* Navbar */
.navbar {
    background: linear-gradient(135deg, #f8a5c2, #f6b8d0);
    padding: 20px 8%;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 15px rgba(219, 112, 147, 0.15);
}

.navbar h2 {
    font-size: 23px;
    font-weight: 700;
}

.navbar a {
    color: #7a3454;
    text-decoration: none;
    font-size: 14px;
    background: #ffe4ee;
    padding: 10px 18px;
    border-radius: 8px;
    transition: 0.3s;
}

.navbar a:hover {
    background: #ffd1e3;
}

/* Container */
.container {
    max-width: 550px;
    margin: 65px auto;
    padding: 0 20px;
}

/* Card */
.card {
    background: #ffffff;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(219, 112, 147, 0.12);
    border: 1px solid #ffd6e5;
}

.card h2 {
    color: #c65385;
    font-size: 25px;
    margin-bottom: 10px;
}

.subtitle {
    color: #8a7180;
    font-size: 14px;
    margin-bottom: 30px;
    line-height: 1.6;
}

/* Form */
.form-group {
    margin-bottom: 23px;
}

label {
    display: block;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 9px;
    color: #75465e;
}

input,
select {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #f5c6d6;
    border-radius: 9px;
    font-size: 14px;
    background: #fffafd;
    outline: none;
    transition: 0.3s;
}

input:focus,
select:focus {
    border-color: #ec8fb5;
    box-shadow: 0 0 0 3px rgba(236, 143, 181, 0.15);
}

/* Button */
.button-group {
    display: flex;
    gap: 12px;
    margin-top: 30px;
}

.btn-save {
    flex: 1;
    background: linear-gradient(135deg, #ec8fb5, #e879a6);
    color: white;
    border: none;
    padding: 13px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.btn-save:hover {
    background: #d65b90;
    transform: translateY(-2px);
}

.btn-back {
    flex: 1;
    background: #ffe4ee;
    color: #a64d75;
    text-decoration: none;
    padding: 13px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    transition: 0.3s;
}

.btn-back:hover {
    background: #ffd1e3;
}

/* Error */
.error {
    color: #dc456f;
    font-size: 13px;
    margin-top: 6px;
}

/* Responsive */
@media (max-width: 600px) {
    .navbar {
        padding: 18px 5%;
        gap: 10px;
    }

    .navbar h2 {
        font-size: 19px;
    }

    .container {
        margin: 35px auto;
    }

    .card {
        padding: 25px 20px;
    }

    .button-group {
        flex-direction: column;
    }
}
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <h2>CatatUang</h2>

        <a href="{{ route('categories.index') }}">
            Kembali ke Kategori
        </a>
    </div>

    <!-- Container -->
    <div class="container">

        <div class="card">

            <h2>Edit Kategori</h2>

            <p class="subtitle">
                Perbarui informasi kategori pemasukan atau
                pengeluaran untuk mengelola keuanganmu.
            </p>

            <form action="{{ route('categories.update', $category->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- Nama Kategori -->
                <div class="form-group">

                    <label for="name">Nama Kategori</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        placeholder="Masukkan nama kategori"
                        required
                    >

                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Jenis Kategori -->
                <div class="form-group">

                    <label for="type">Jenis Kategori</label>

                    <select id="type" name="type" required>

                        <option value="income"
                            {{ old('type', $category->type) == 'income' ? 'selected' : '' }}>
                            Pemasukan
                        </option>

                        <option value="expense"
                            {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>

                    </select>

                    @error('type')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Tombol -->
                <div class="button-group">

                    <a href="{{ route('categories.index') }}"
                       class="btn-back">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
