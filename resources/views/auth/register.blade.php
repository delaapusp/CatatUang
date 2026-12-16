<!DOCTYPE html>
<html>
<head>
    <title>Register CatatUang</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }

        .box{
            background:white;
            width:400px;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 15px rgba(0,0,0,.1);
        }

        h2{
            text-align:center;
            color:#7c3aed;
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-top:10px;
        }

        input{
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:5px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            margin-top:20px;
            padding:10px;
            border:none;
            border-radius:5px;
            background:#7c3aed;
            color:white;
            cursor:pointer;
        }

        button:hover{
            background:#6d28d9;
        }

        .login-link{
            text-align:center;
            margin-top:15px;
        }
    </style>
</head>
<body>

<div class="box">

    <h2>Register CatatUang</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">
            Register
        </button>

    </form>

    <div class="login-link">
        <a href="{{ route('login') }}">
            Sudah punya akun? Login
        </a>
    </div>

</div>

</body>
</html>