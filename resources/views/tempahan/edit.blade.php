<!DOCTYPE html>
<html>
<head>
    <title>Kemaskini Maklumat Tempahan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            padding: 30px;
            background: url('{{ asset('images/bg16.jpg') }}') no-repeat center center fixed;
            background-size: cover;

        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            background-color: #fff;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-group {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            padding: 10px 20px;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-update { background-color: #3498db; }
        .btn-back { background-color: #95a5a6; }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>
    @php use Carbon\Carbon; @endphp

    

    <!-- Papar error jika ada -->
    @if ($errors->any())
        <div style="background-color: #f2dede; color: #a94442; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tempahan.update', $tempahan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h1>Kemaskini Maklumat Tempahan</h1>

        <label for="nama_penempah">Nama Pemohon:</label>
        <input type="text" id="nama_penempah" name="nama_penempah" value="{{ old('nama_penempah', $tempahan->nama_penempah) }}" required>

        <label for="ic">No. IC:</label>
        <input type="text" id="ic" name="ic" value="{{ old('ic', $tempahan->ic) }}" required>

        <label for="telefon">No. Telefon:</label>
        <input type="text" id="telefon" name="telefon" value="{{ old('telefon', $tempahan->telefon) }}" required>

        <label for="nama_jenazah">Nama Simati:</label>
        <input type="text" id="nama_jenazah" name="nama_jenazah" value="{{ old('nama_jenazah', $tempahan->nama_jenazah) }}" required>

        <label for="kategori">Kategori:</label>
        <select name="kategori" id="kategori" required>
            <option value="Bayi" {{ old('kategori', $tempahan->kategori) == 'Bayi' ? 'selected' : '' }}>Bayi</option>
            <option value="Kanak-kanak" {{ old('kategori', $tempahan->kategori) == 'Kanak-kanak' ? 'selected' : '' }}>Kanak-kanak</option>
            <option value="Dewasa" {{ old('kategori', $tempahan->kategori) == 'Dewasa' ? 'selected' : '' }}>Dewasa</option>
        </select>

        <label for="jantina">Jantina:</label>
        <select name="jantina" id="jantina" required>
            <option value="Lelaki" {{ old('jantina', $tempahan->jantina) == 'Lelaki' ? 'selected' : '' }}>Lelaki</option>
            <option value="Perempuan" {{ old('jantina', $tempahan->jantina) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label for="fee_proses">Fee Proses (RM):</label>
        <input type="number" id="fee_proses" name="fee_proses" step="0.01" min="0"
        value="{{ old('fee_proses', $tempahan->fee_proses) }}" required>


        <label for="tarikh_tempahan">Tarikh Tempahan:</label>
        <input type="date" id="tarikh_tempahan" name="tarikh_tempahan"
            value="{{ old('tarikh_tempahan', Carbon::parse($tempahan->tarikh_tempahan)->format('Y-m-d')) }}" required>

        <label for="kubur_id">Pilih Plot Kubur:</label>
        <select name="kubur_id" id="kubur_id" required>
            @foreach ($kuburs as $kubur)
                @if (!$kubur->is_reserved || $kubur->id == $tempahan->kubur_id)
                    <option value="{{ $kubur->id }}" {{ old('kubur_id', $tempahan->kubur_id) == $kubur->id ? 'selected' : '' }}>
                        Plot {{ $kubur->plot_no }}
                    </option>
                @endif
            @endforeach
        </select>

        <div class="btn-group">
            <button type="submit" class="btn btn-update">Kemaskini</button>
            <a href="{{ route('tempahan.index') }}" class="btn btn-back">Kembali</a>
        </div>
    </form>
</body>
</html>
