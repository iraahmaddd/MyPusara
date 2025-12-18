<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Log Masuk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('{{ asset('images/bg16.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
         }

        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #34495e;
        }
        .error {
            color: red;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        .register-link {
            display: block;
            margin-top: 15px;
            color: #2c3e50;
            text-decoration: none;
            font-size: 0.9em;
        }
        .register-link:hover {
            text-decoration: underline;
        }
        h3 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <h3>Log Masuk MyPusara</h3>

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Kata Laluan" required>

        <select name="role" required>
            <option value="">-- Pilih Peranan --</option>
            <option value="pemohon">Pemohon</option>
            <option value="admin">Pengurus</option>
        </select>

        <button type="submit">Log Masuk</button>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror
        @error('role')
            <div class="error">{{ $message }}</div>
        @enderror

        <a href="{{ route('register') }}" class="register-link">Belum ada akaun? Daftar di sini</a>
    </form>
</body>
</html>
