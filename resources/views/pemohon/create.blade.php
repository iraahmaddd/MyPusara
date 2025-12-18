<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Tempahan Kubur (Pemohon)</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f5f7fa; margin:0; padding:0; 
        background: url('{{ asset('images/bg16.jpg') }}') no-repeat center center fixed;
        background-size: cover;}
        header { background:#2c3e50; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
        header h2 { margin:0; }
        .header-buttons { display:flex; gap:10px; }
        header a { background:#e74c3c; color:white; text-decoration:none; padding:8px 15px; border-radius:5px; font-weight:bold; transition:0.3s; }
        header a:hover { background:#c0392b; }
        .btn-senarai { background:#f1c40f; color:black !important; }
        .btn-senarai:hover { background:#d4ac0d; }

        main { max-width:650px; margin:40px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
        h3 { text-align:center; color:#34495e; }
        label { font-weight:600; display:block; margin-top:15px; }
        input, select { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
        button { background:#27ae60; color:white; padding:12px; width:100%; border:none; border-radius:6px; font-size:16px; font-weight:bold; margin-top:25px; cursor:pointer; transition:0.3s; }
        button:hover { background:#219150; }
        .fee-box { background:#ecf0f1; padding:15px; border-left:5px solid #27ae60; margin-top:20px; border-radius:6px; }
        .success-msg { background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:15px; }
        .error-msg { background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:10px; }
    </style>
</head>
<body>

<header>
    <h2>MyPusara</h2>

    <div class="header-buttons">
        <a href="{{ route('pemohon.tempahan') }}" class="btn-senarai">Senarai Tempahan</a>

        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-pemohon').submit();">Log Keluar</a>
        <form id="logout-form-pemohon" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>
</header>

<main>
    <h3>Borang Permohonan Tempahan Kubur</h3>

    @if(session('success')) <div class="success-msg">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="error-msg">{{ session('error') }}</div> @endif
    @if ($errors->any())
        <div class="error-msg">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pemohon.store') }}">
        @csrf

        <label>Nama Pemohon:</label>
       <input type="text" name="nama_penempah" value="{{ old('nama_penempah', Auth::user()->name ?? '') }}" required>

@if(!Auth::check())
    <input type="email" name="email" value="{{ old('email') }}" required>
@endif


        <label>No. Kad Pengenalan:</label>
        <input type="text" name="ic" value="{{ old('ic') }}" required>

        <label>No. Telefon:</label>
        <input type="text" name="telefon" value="{{ old('telefon') }}" required>

        <label>Tarikh Tempahan:</label>
        <input type="date" name="tarikh_tempahan" value="{{ old('tarikh_tempahan', now()->format('Y-m-d')) }}" required>

        <label>Nama Simati:</label>
        <input type="text" name="nama_jenazah" value="{{ old('nama_jenazah') }}" required>

        <label>Kategori:</label>
        <select name="kategori" required>
            <option value="">-- Pilih --</option>
            <option value="Bayi" {{ old('kategori')=='Bayi' ? 'selected' : '' }}>Bayi</option>
            <option value="Kanak-kanak" {{ old('kategori')=='Kanak-kanak' ? 'selected' : '' }}>Kanak-kanak</option>
            <option value="Dewasa" {{ old('kategori')=='Dewasa' ? 'selected' : '' }}>Dewasa</option>
        </select>

        <label>Jantina:</label>
        <select name="jantina" required>
            <option value="">-- Pilih --</option>
            <option value="Lelaki" {{ old('jantina')=='Lelaki' ? 'selected' : '' }}>Lelaki</option>
            <option value="Perempuan" {{ old('jantina')=='Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <div class="fee-box">
            <strong>Yuran Proses:</strong> RM 50.00
        </div>

        <button type="submit">Hantar Permohonan</button>
    </form>
</main>

</body>

<script>
    // Set interval check setiap 30 saat
    setInterval(async () => {
        try {
            const response = await fetch("{{ route('dashboard') }}", {
                method: "GET",
                headers: { "X-Requested-With": "XMLHttpRequest" }
            });
            // Kalau fetch status 401 / redirect
            if (!response.ok) {
                window.location.href = "{{ route('login') }}";
            }
        } catch(e) {
            // Jika server tak reachable, redirect ke login
            window.location.href = "{{ route('login') }}";
        }
    }, 30000); // 30 saat
</script>

</html>
