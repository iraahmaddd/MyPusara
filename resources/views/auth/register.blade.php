<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: url('{{ asset('images/bg16.jpg') }}') no-repeat center center fixed;
            background-size: cover;

        }
        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 8px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { opacity: 0.9; }
        .error { color: red; font-size: 0.9em; margin-bottom: 10px; }
        .link-login { text-align: center; margin-top: 15px; font-size: 0.9em; }
        .link-login a { color: #2c3e50; text-decoration: underline; }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <h3 style="text-align:center; margin-bottom:15px;">Daftar Akaun Baru</h3>

        <input type="text" name="name" placeholder="Nama Penuh" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <input type="password" name="password" placeholder="Kata Laluan" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <input type="password" name="password_confirmation" placeholder="Sahkan Kata Laluan" required>

        <button type="submit">Daftar</button>

        <div class="link-login">
            Sudah ada akaun? <a href="{{ route('login') }}">Log Masuk</a>
        </div>
    </form>
</body>
</html>
