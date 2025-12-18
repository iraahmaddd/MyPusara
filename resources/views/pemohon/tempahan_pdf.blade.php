<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Rekod Tempahan</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f7f9fc; 
            padding: 20px;
        }
        h2 { 
            text-align: center; 
            color: #2c3e50;
        }
        .info { 
            background: #fff; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            max-width: 600px; 
            margin: 20px auto; 
        }
        .info p { 
            margin: 6px 0; 
            font-size: 15px;
        }
        .paid { 
            color: green; 
            font-weight: bold; 
        }
        .alert {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            border-radius: 6px;
            padding: 10px 15px;
            margin-top: 15px;
            font-size: 14px;
        }
        img { 
            max-width: 250px; 
            margin-top: 10px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            display: block; 
        }
    </style>
</head>
<body>
    <h2>Rekod Tempahan Saya</h2>

    <div class="info">
        <p><strong>Nama Pemohon:</strong> {{ $tempahan->nama_penempah }}</p>
        <p><strong>No. IC:</strong> {{ $tempahan->ic }}</p>
        <p><strong>Nama Si Mati:</strong> {{ $tempahan->nama_jenazah }}</p>
        <p><strong>Tarikh Tempahan:</strong> {{ \Carbon\Carbon::parse($tempahan->tarikh_tempahan)->format('d/m/Y') }}</p>
        <p><strong>Fee Proses (RM):</strong> {{ number_format($tempahan->fee_proses, 2) }}</p>
        <p><strong>Status:</strong>{{ ucfirst($tempahan->status) }}</p>

        <p><strong>Plot Kubur:</strong> 
            {{ $tempahan->kubur ? 'Plot '.$tempahan->kubur->plot_no : 'Belum Ditetapkan' }}
        </p>

        {{-- Alert jika plot belum ditetapkan --}}
        @if(!$tempahan->kubur)
            <div class="alert">
                 Nombor plot kubur akan ditetapkan selepas status permohonan diluluskan oleh pengurus kubur.
            </div>
        @endif



        <p><strong>Status Bayaran:</strong> 
            @if($tempahan->is_paid)
                <span class="paid">Telah Dibayar</span>
            @else
                Belum Dibayar
            @endif
        </p>

        @if($tempahan->bukti_pembayaran)
            <p><strong>Bukti Pembayaran:</strong></p>
            <img src="{{ public_path('storage/bukti/'.$tempahan->bukti_pembayaran) }}" alt="Bukti Pembayaran">
        @else
            <p>Tiada bukti pembayaran dimuat naik.</p>
        @endif
    </div>
</body>
</html>
