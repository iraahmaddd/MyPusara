<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Tempahan Plot Kubur</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #66C3FF; padding: 30px;
        background: url('{{ asset('images/jpg') }}') no-repeat center center fixed;
        background-size: cover;
 }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 25px; }
        .plot-grid { display: grid; grid-template-columns: repeat(10, 1fr); gap: 8px; max-width: 800px; margin: 0 auto 30px; }
        .plot { padding: 10px 0; border-radius: 6px; text-align: center; font-weight: bold; cursor: pointer; transition: 0.2s; font-size: 13px; }
        .available { background: #2ecc71; color: #fff; }
        .reserved { background: #e74c3c; color: #fff; cursor: not-allowed; }
        .selected { background: #3498db; color: #fff; }
        form { max-width: 500px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); display: none; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #2ecc71; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-weight: bold; }
        button:hover { background: #27ae60; }

        .btn-back {
            display: inline-block;          /* jadikan macam button */
            text-align: center;
            background-color: #95a5a6;     /* warna kelabu */
            color: white;                   /* warna teks */
            padding: 10px 20px;             /* saiz button */
            border-radius: 5px;             /* bucu bulat */
            text-decoration: none;          /* hilangkan underline */
            margin-top: 20px;               /* jarak atas */
            transition: background 0.3s;    /* effect hover smooth */
        }

        .btn-back:hover {
            background-color: #7f8c8d;      /* warna hover */
        }

    </style>
</head>
<body>
<h1>Sistem Tempahan Plot Tanah Perkuburan</h1>

<!-- Grid -->
<div class="plot-grid" id="plotGrid">
    @foreach($kuburs as $kubur)
        <div class="plot {{ $kubur->is_reserved ? 'reserved' : 'available' }}"
             data-id="{{ $kubur->id }}"
             data-plot="{{ $kubur->plot_no }}">
            {{ $kubur->plot_no }}
        </div>
    @endforeach
</div>

<!-- Form Tempahan -->
<form id="bookingForm" method="POST" action="{{ route('tempahan.store') }}">
    @csrf
    <input type="hidden" name="plot_no" id="plot_no">
    <input type="hidden" name="kubur_id" id="kubur_id">

    <h2 style="text-align:center;">Maklumat Tempahan</h2>
    <label>Nama Penmohon:</label>
    <input type="text" name="nama_penempah" required>

    <label>No. Kad Pengenalan:</label>
    <input type="text" name="ic" required>

    <label>No. Telefon:</label>
    <input type="text" name="telefon" required>

    <label>Emel Pemohon:</label>
    <input type="email" name="email" required>


    <label>Tarikh Tempahan:</label>
    <input type="date" name="tarikh_tempahan" value="{{ now()->format('Y-m-d') }}" required>

    <label>Nama Simati:</label>
    <input type="text" name="nama_jenazah" required>

    <label>Kategori:</label>
    <select name="kategori" required>
        <option value="">-- Pilih --</option>
        <option value="Bayi">Bayi</option>
        <option value="Kanak-kanak">Kanak-kanak</option>
        <option value="Dewasa">Dewasa</option>
    </select>

    <label>Jantina:</label>
    <select name="jantina" required>
        <option value="">-- Pilih --</option>
        <option value="Lelaki">Lelaki</option>
        <option value="Perempuan">Perempuan</option>
    </select>

    <label>Fee Proses (RM):</label>
    <input type="number" name="fee_proses" step="0.01" min="0" value="0.00" required>

    <button type="submit">Hantar Tempahan</button>
</form>

<a href="{{ route('tempahan.index') }}" class="btn-back">Kembali</a>


<script>
    document.querySelectorAll('.plot').forEach(plot => {
        plot.addEventListener('click', () => {
            if (plot.classList.contains('reserved')) return;

            document.querySelectorAll('.plot').forEach(p => p.classList.remove('selected'));
            plot.classList.add('selected');

            document.getElementById('plot_no').value = plot.dataset.plot;
            document.getElementById('kubur_id').value = plot.dataset.id;
            document.getElementById('bookingForm').style.display = 'block';
            window.scrollTo({ top: document.getElementById('bookingForm').offsetTop, behavior: 'smooth' });
        });
    });
</script>
</body>
</html>
