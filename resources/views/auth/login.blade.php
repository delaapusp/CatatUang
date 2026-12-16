
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CatatUang</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f5, #fce7f3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(200, 100, 140, 0.12);
            border: 1px solid #fbe0eb;
        }

        .logo {
            text-align: center;
            font-size: 42px;
            margin-bottom: 8px;
        }

        h2 {
            text-align: center;
            color: #c65c88;
            margin: 0 0 8px;
            font-size: 28px;
        }

        .subtitle {
            text-align: center;
            color: #927786;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #59404b;
            font-weight: 600;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #f1c3d6;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            background: #fff9fb;
            color: #59404b;
            transition: 0.2s;
        }

        input:focus {
            border-color: #e879a9;
            box-shadow: 0 0 0 3px #fce7f3;
            background: white;
        }

        input::placeholder {
            color: #b99aaa;
        }

        button {
            width: 100%;
            background: #e879a9;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #d85b91;
            transform: translateY(-2px);
        }

        .error-box {
            background: #fff0f0;
            color: #c2415d;
            border: 1px solid #ffd1d8;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .success-box {
            background: #f0fff4;
            color: #27834b;
            border: 1px solid #c6efd3;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #927786;
        }

        .register-link a {
            color: #d85b91;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="logo">💰</div>

    <h2>CatatUang</h2>

    <p class="subtitle">
        Kelola keuangan pribadi dengan lebih mudah ♡
    </p>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="success-box">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if($errors->any())
        <div class="error-box">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit">
            Login Sekarang ♡
        </button>

    </form>

    <div class="register-link">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar Sekarang</a>
    </div>

</div>

</body>
</html>
