<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Tempahan Saya</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
            background: url('{{ asset('images/bg16.jpg') }}') no-repeat center center fixed;
            background-size: cover;

        }
        header {
            background: #2d3748;
            color: white;
            padding: 15px 30px;
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #f8fafc;
        }
        a.btn, button.btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }
        a.btn:hover, button.btn:hover {
            background: #1e40af;
        }
        .total {
            text-align: right;
            font-weight: 600;
            padding-top: 10px;
        }
        .paid {
            color: green;
            font-weight: 600;
        }
        .qr-section {
            margin-top: 20px;
            text-align: center;
        }
        .qr-section img {
            width: 180px;
            height: 180px;
        }
        input[type="file"] {
            margin-top: 5px;
            margin-bottom: 5px;
        }
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        .btn-container a {
            margin: 5px;
        }
        .action-buttons a, .action-buttons form {
            display: inline-block;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Senarai Tempahan Saya</h1>
    </header>

    <div class="container">
        <!-- Success Message -->
        @if(session('success'))
            <div style="background:#d1fae5; color:#065f46; padding:10px; border-radius:6px;">
                {{ session('success') }}
            </div>
        @endif

        @if($tempahans->isEmpty())
            <p>Tiada tempahan direkodkan.</p>
        @else
        @php $jumlahBayaran = 0; @endphp
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Si Mati</th>
                    <th>Tarikh Tempahan</th>
                    <th>Fee Proses (RM)</th>
                    <th>Plot Kubur</th>
                    <th>Status</th>  
                    <th>Bayaran</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tempahans as $t)
                    @php $jumlahBayaran += $t->fee_proses; @endphp
                    <tr>
                        <td>{{ $t->id }}</td>
                        <td>{{ $t->nama_jenazah }}</td>
                        <td>{{ $t->created_at->format('d/m/Y') }}</td>
                        <td>{{ number_format($t->fee_proses, 2) }}</td>
                        <td>{{ $t->kubur ? 'Plot '.$t->kubur->plot_no : 'Belum Ditetapkan' }}</td>
                        <td>{{ ucfirst($t->status) }}</td>
                       
                        <td>
                            @if(!$t->is_paid)
                                <form action="{{ route('pemohon.uploadBukti', $t->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="file" name="bukti" accept="image/*" required>
                                    <button type="submit" class="btn">Hantar Bukti</button>
                                </form>
                            @else
                                <span class="paid">Telah Dibayar</span><br>
                                <a href="{{ asset('storage/bukti/'.$t->bukti_pembayaran) }}" target="_blank" class="btn">Status Bayaran</a>
                            @endif
                        </td>
                        <td class="action-buttons">
                            <!-- Button Cetak PDF -->
                            <a href="{{ route('pemohon.pdf', $t->id) }}" class="btn" target="_blank">Cetak PDF</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Jumlah Bayaran: RM {{ number_format($jumlahBayaran, 2) }}
        </div>

        <div class="qr-section">
            <p>Bayar melalui QR Code / e-Wallet:</p>
            <img src="{{ asset('qr/qr_payment.jpeg') }}" alt="QR Code Pembayaran" style="max-width:200px;">
            <p>Scan QR code untuk buat bayaran.</p>
        </div>
        @endif

        <div class="btn-container">
            <a href="{{ route('pemohon.create') }}" class="btn">+ Tempahan Baru</a>
            <a href="{{ route('pemohon.create') }}" class="btn">Kembali</a>
            <p>Sebarang pertanyaan hubungi : 0176789654('PENGURUS')</p>

        </div>
    </div>
</body>
</html>
