<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Senarai Maklumat Tempahan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f2f2f2; padding:30px; margin:0; 
        background: url('{{ asset('images/bg16.jpg') }}') no-repeat center center fixed;
        background-size: cover;}
        .container { max-width:1200px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }

        .header-top { position:relative; margin-bottom:20px; }
        .header-top h1 { text-align:center; color:#2c3e50; margin:0; }
        .logout-btn { position:absolute; right:0; top:50%; transform:translateY(-50%); background:#e74c3c; color:#fff; padding:6px 12px; border-radius:5px; text-decoration:none; font-weight:bold; }
        .logout-btn:hover { background:#c0392b; }

        .success, .error { padding:12px; border-radius:5px; margin-bottom:20px; font-size:0.9rem; }
        .success { background:#dff0d8; border-left:5px solid #3c763d; color:#3c763d; }
        .error { background:#f2dede; border-left:5px solid #a94442; color:#a94442; }

        .btn-tambah, .btn-edit, .btn-delete { padding:6px 12px; border-radius:6px; text-decoration:none; font-size:0.85rem; margin:3px; display:inline-block; }
        .btn-tambah { background:#27ae60; color:white; }
        .btn-edit { background:#f39c12; color:white; }
        .btn-delete { background:#c0392b; color:white; border:none; cursor:pointer; }
        .btn-tambah:hover { background:#1e8449; }
        .btn-edit:hover { background:#d35400; }
        .btn-delete:hover { background:#a93226; }

        .table-responsive { overflow-x:auto; }
        table { width:100%; border-collapse: collapse; min-width:900px; }
        th, td { padding:6px 8px; font-size:0.85rem; text-align:center; border-bottom:1px solid #ddd; }
        th { background:#34495e; color:white; }
        tr:hover { background:#f9f9f9; }

        .status-select { font-size:0.8rem; padding:3px 5px; border-radius:4px; }

        /* ==================== BUTTON GAP AREA ==================== */
        .actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px; /* Jarak antara setiap butang */
            flex-wrap: wrap; /* Kalau tak muat, turun ke bawah */
        }

        .actions a, 
        .actions form button {
            flex-shrink: 0; /* Elak mengecil */
        }

        .actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px; /* jarak antara butang */
    flex-wrap: nowrap; /* kekalkan sebaris */
}

.actions a,
.actions form {
    display: inline-block;
}

.actions form {
    margin: 0;
}

.actions form button {
    display: inline-block;
    padding: 6px 12px;
}

    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header-top">
            <h1>Senarai Maklumat Plot Tanah Perkuburan MyPusara</h1>

            <!-- Logout Button -->
            <a href="#" class="logout-btn"
               onclick="event.preventDefault(); document.getElementById('logout-form-admin').submit();">⎋ Log Keluar</a>
            <form id="logout-form-admin" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>

        <!-- Messages -->
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <!-- Buttons Tambah & Padam Lama -->
        <div style="margin-bottom:15px;">
            <a href="{{ route('tempahan.create') }}" class="btn-tambah">+ Tambah Tempahan Baru</a>
            <form method="POST" action="{{ route('tempahan.deleteLama') }}" style="display:inline;" onsubmit="return confirm('Padam semua tempahan lebih setahun?')">
                @csrf
                <button type="submit" class="btn-delete">Padam Tempahan Lama</button>
            </form>
        </div>

        <!-- Table Tempahan -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pemohon</th>
                        <th>No. IC</th>
                        <th>No. Telefon</th>
                        <th>Nama Simati</th>
                        <th>Kategori</th>
                        <th>Jantina</th>
                        <th>Fee Proses</th>
                        <th>Plot Kubur</th>
                        <th>Emel</th>
                        <th>Tarikh Tempahan</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tempahans as $tempahan)
                        <tr>
                            <td>{{ $tempahan->nama_penempah }}</td>
                            <td>{{ $tempahan->ic }}</td>
                            <td>{{ $tempahan->telefon }}</td>
                            <td>{{ $tempahan->nama_jenazah }}</td>
                            <td>{{ ucfirst($tempahan->kategori) }}</td>
                            <td>{{ ucfirst($tempahan->jantina) }}</td>
                            <td>{{ number_format($tempahan->fee_proses,2) }}</td>
                            <td>{{ $tempahan->kubur ? 'Plot '.$tempahan->kubur->plot_no : 'Belum Ditetapkan' }}</td>
                            <td>{{ $tempahan->user ? $tempahan->user->email : '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($tempahan->tarikh_tempahan)->format('d/m/Y') }}</td>
                            <td>
                                <form action="{{ route('tempahan.updateStatus', $tempahan->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="status-select" onchange="this.form.submit()">
                                        <option value="Dalam Proses" {{ $tempahan->status == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses</option>
                                        <option value="Diluluskan" {{ $tempahan->status == 'Diluluskan' ? 'selected' : '' }}>Diluluskan</option>
                                        <option value="Ditolak" {{ $tempahan->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </form>
                            </td>
                            <td class="actions">
                                <a href="{{ route('tempahan.edit', $tempahan->id) }}" class="btn-edit">Kemaskini</a>
                                <a href="{{ route('tempahan.bukti', $tempahan->id) }}" class="btn-tambah" style="background-color:#3498db;">Bayaran</a>
                                <a href="{{ route('tempahan.pdf', $tempahan->id) }}" class="btn-edit" style="background-color:#f1c40f; color:#333;">Cetak</a>
                                <form action="{{ route('tempahan.destroy', $tempahan->id) }}" method="POST" onsubmit="return confirm('Padam tempahan ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Padam</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">Tiada tempahan direkodkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

<script>
    // Auto check session setiap 30 saat
    setInterval(async () => {
        try {
            const response = await fetch("{{ route('dashboard') }}", {
                method: "GET",
                headers: { "X-Requested-With": "XMLHttpRequest" }
            });
            if (!response.ok) {
                window.location.href = "{{ route('login') }}";
            }
        } catch(e) {
            window.location.href = "{{ route('login') }}";
        }
    }, 30000);
</script>

</html>
