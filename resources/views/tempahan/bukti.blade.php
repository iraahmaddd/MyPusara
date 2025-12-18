<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran Tempahan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 750px;
            margin: 50px auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .info {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .info p {
            margin: 8px 0;
            font-size: 1rem;
            color: #374151;
        }
        .info p strong {
            color: #111827;
        }
        .status-paid {
            color: #10b981;
            font-weight: 600;
        }
        .status-unpaid {
            color: #ef4444;
            font-weight: 600;
        }
        .bukti {
            text-align: center;
            margin-bottom: 25px;
        }
        .bukti img {
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .btn, .btn-update {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            font-weight: 500;
            text-align: center;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover, .btn-update:hover {
            background: #2563eb;
        }
        select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 1rem;
            margin-left: 5px;
        }
        @media (max-width: 600px) {
            .container { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bukti Pembayaran Tempahan</h2>

        <div class="info">
            <p><strong>Nama Pemohon:</strong> {{ $tempahan->nama_penempah }}</p>
            <p><strong>No. IC:</strong> {{ $tempahan->ic }}</p>
            <p><strong>Nama Si Mati:</strong> {{ $tempahan->nama_jenazah }}</p>
            <p><strong>Tarikh Tempahan:</strong> {{ $tempahan->tarikh_tempahan->format('d/m/Y') }}</p>
            <p><strong>Fee Proses (RM):</strong> {{ number_format($tempahan->fee_proses, 2) }}</p>
            <p><strong>Status Bayaran:</strong> 
                @if(Auth::user()->role === 'admin')
                    <form action="{{ route('tempahan.updatePaymentStatus', $tempahan->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <select name="is_paid" onchange="this.form.submit()">
                            <option value="0" {{ !$tempahan->is_paid ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="1" {{ $tempahan->is_paid ? 'selected' : '' }}>Telah Dibayar</option>
                        </select>
                    </form>
                @else
                    @if($tempahan->is_paid)
                        <span class="status-paid">Telah Dibayar</span>
                    @else
                        <span class="status-unpaid">Belum Dibayar</span>
                    @endif
                @endif
            </p>
        </div>

        <div class="bukti">
            @if($tempahan->bukti_pembayaran)
                <p><strong>Bukti Pembayaran:</strong></p>
                <img src="{{ asset('storage/bukti/'.$tempahan->bukti_pembayaran) }}" alt="Bukti Pembayaran">
            @else
                <p>Tiada bukti pembayaran dimuat naik.</p>
            @endif
        </div>

        <div style="text-align:center;">
            <a href="{{ route('tempahan.index') }}" class="btn">Kembali ke Senarai Tempahan</a>
        </div>
    </div>
</body>
</html>
