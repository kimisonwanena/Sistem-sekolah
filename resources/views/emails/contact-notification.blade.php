{{-- 
    ============================================================
    Template Email Notifikasi Pesan Kontak - SMPN KUTIME
    Email ini dikirim ke email sekolah saat ada pesan masuk dari form kontak
    ============================================================
--}}

<!DOCTYPE html>
<html>
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="utf-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Kontak Baru - SMPN KUTIME</title>
    <style>
        {{-- Style dasar email --}}
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        {{-- Header email dengan warna biru --}}
        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        {{-- Konten email --}}
        .content {
            background-color: #f8f9fa;
            padding: 30px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }
        {{-- Box informasi kontak --}}
        .info-box {
            background-color: #fff;
            border: 1px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        {{-- Label informasi --}}
        .info-label {
            font-weight: bold;
            color: #555;
        }
        {{-- Box pesan --}}
        .message-box {
            background-color: #fff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
        }
        {{-- Footer email --}}
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 12px;
        }
    </style>
</head>
<body>
    {{-- Header email --}}
    <div class="header">
        <h1>📬 Pesan Baru dari Website SMPN KUTIME</h1>
    </div>
    
    {{-- Konten utama email --}}
    <div class="content">
        <p>Yth. Administrator SMPN KUTIME,</p>
        
        <p>Anda menerima pesan baru dari form kontak website. Berikut detailnya:</p>
        
        {{-- Box informasi pengirim --}}
        <div class="info-box">
            <p><span class="info-label">Nama:</span> {{ $nama }}</p>
            <p><span class="info-label">Email:</span> {{ $email }}</p>
            <p><span class="info-label">No. Telepon:</span> {{ $telepon }}</p>
            <p><span class="info-label">Subjek:</span> {{ $subjek }}</p>
            <p><span class="info-label">Waktu:</span> {{ $waktu }}</p>
        </div>
        
        {{-- Box pesan --}}
        <div class="message-box">
            <p><strong>Isi Pesan:</strong></p>
            <p>{{ $pesan }}</p>
        </div>
        
        {{-- Ajakan untuk membalas --}}
        <p>Silakan hubungi pengirim di <strong>{{ $email }}</strong> untuk memberikan respon.</p>
    </div>
    
    {{-- Footer email --}}
    <div class="footer">
        <p>Ini adalah email otomatis dari sistem website SMPN KUTIME.</p>
        <p>&copy; {{ date('Y') }} SMPN KUTIME</p>
    </div>
</body>
</html>

