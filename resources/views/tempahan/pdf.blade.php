<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PDF Tempahan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align:center; }
        .info { margin-bottom:20px; }
        .info p { margin:3px 0; }
        .paid { color: green; font-weight: bold; }
        img { max-width: 250px; margin-top:10px; border:1px solid #ddd; border-radius:5px; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ccc; padding:8px; text-align:left; }
        th { background:#f0f0f0; }
    </style>
</head>
<body>
    <h2>Rekod Tempahan</h2>

    <div class="info">
        <p><strong>Nama Pemohon:</strong> {{ $tempahan->nama_penempah }}</p>
        <p><strong>No. IC:</strong> {{ $tempahan->ic }}</p>
        <p><strong>Nama Si Mati:</strong> {{ $tempahan->nama_jenazah }}</p>
        <p><strong>Tarikh Tempahan:</strong> {{ \Carbon\Carbon::parse($tempahan->tarikh_tempahan)->format('d/m/Y') }}</p>
        <p><strong>Fee Proses (RM):</strong> {{ number_format($tempahan->fee_proses, 2) }}</p>
        <p><strong>Plot Kubur:</strong> {{ $tempahan->kubur ? 'Plot '.$tempahan->kubur->plot_no : 'Belum Ditetapkan' }}</p>
        <p><strong>Status Bayaran:</strong> 
            @if($tempahan->is_paid)
                <span class="paid">Telah Dibayar</span>
            @else
                Belum Dibayar
            @endif  
        </p>
    </div>

    @if($tempahan->bukti_pembayaran)
        <p><strong>Bukti Pembayaran:</strong></p>
        <img src="{{ public_path('storage/bukti/'.$tempahan->bukti_pembayaran) }}" alt="Bukti Pembayaran">
    @else
        <p>Tiada bukti pembayaran dimuat naik.</p>
    @endif
</body>
</html>
