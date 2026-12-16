
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil CatatUang</title>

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

        .profile-container {
            min-height: 90vh;
            padding: 20px 15px;
        }

        .profile-card {
            max-width: 650px;
            margin: 20px auto;
            padding: 30px;
            background: white;
            border: 1px solid #fbe0eb;
            border-radius: 17px;
            box-shadow: 0 4px 12px rgba(180,100,130,.08);
        }

        .profile-card h2 {
            color: #c65c88;
            font-size: 24px;
            font-weight: bold;
        }

        .subtitle {
            color: #9273bd;
            margin-bottom: 25px;
        }

        .photo-section {
            text-align: center;
            margin: 25px 0;
        }

        .profile-photo,
        .profile-placeholder {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            margin: auto;
            border: 4px solid #f4dce6;
        }

        .profile-placeholder {
            background: #fff0f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
        }

        .photo-section h3 {
            margin-top: 12px;
            font-size: 19px;
            font-weight: bold;
        }

        .photo-section p {
            color: #9273bd;
        }

        .photo-section input {
            display: block;
            margin: 15px auto;
            max-width: 100%;
        }

        .upload-button,
        .save-button {
            background: #e879a9;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
        }

        .upload-button:hover,
        .save-button:hover {
            background: #d85b91;
        }

        .form-title {
            color: #c65c88;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 11px;
            border: 1px solid #f4dce6;
            border-radius: 8px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #e879a9;
        }

        .back-button {
            display: inline-block;
            background: #9273bd;
            color: white;
            padding: 10px 16px;
            border-radius: 9px;
            text-decoration: none;
        }

        .back-button:hover {
            background: #7956a8;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }

        .photo-info {
            margin-top: 12px;
            font-size: 13px;
        }

        hr {
            border: none;
            border-top: 1px solid #f4dce6;
            margin: 25px 0;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .profile-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="profile-container">

        <a href="{{ route('dashboard') }}" class="back-button">
            ← Kembali ke Dashboard
        </a>

        <div class="profile-card">

            <h2>Profil Akun</h2>
            <p class="subtitle">
                Kelola informasi akun CatatUang kamu.
            </p>

            <!-- FOTO PROFIL -->
            <div class="photo-section">

                @if($user->profile_photo_path)

                    <img
                        src="{{ asset('storage/' . $user->profile_photo_path) }}"
                        class="profile-photo"
                        alt="Foto Profil">

                @else

                    <div class="profile-placeholder">
                        👤
                    </div>

                @endif

                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>

                @if(!$user->profile_photo_path)

                    <form action="{{ route('profile.upload-photo') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="file"
                               name="photo"
                               accept="image/png,image/jpeg"
                               required>

                        @error('photo')
                            <p class="error">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="upload-button">
                            Unggah Foto Profil
                        </button>

                    </form>

                @else

                    <p class="photo-info">
                        Foto profil sudah diunggah.
                    </p>

                @endif

            </div>

            <hr>

            <!-- INFORMASI AKUN -->
            <h3 class="form-title">Informasi Akun</h3>

            @if(session('success'))
                <p class="success">{{ session('success') }}</p>
            @endif

            @if(session('error'))
                <p class="error">{{ session('error') }}</p>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">

                @csrf
                @method('PATCH')

                <div class="form-group">

                    <label>Nama Lengkap</label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required>

                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required>

                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </div>

</body>
</html>
