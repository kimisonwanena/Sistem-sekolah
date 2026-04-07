{{-- 
    ============================================================
    Template Email PPDB Diterima - SMPN KUTIME
    Email ini dikirim ke calon siswa yang pendaftarannya diterima
    ============================================================
--}}

<!DOCTYPE html>
<html>
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="utf-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PPDB Diterima</title>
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
        {{-- Header email dengan warna hijau --}}
        .header {
            background-color: #28a745;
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
        {{-- Box informasi akun --}}
        .info-box {
            background-color: #fff;
            border: 1px solid #28a745;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        {{-- Label informasi --}}
        .info-label {
            font-weight: bold;
            color: #555;
        }
        {{-- Footer email --}}
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 12px;
        }
        {{-- Tombol --}}
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    {{-- Header email --}}
    <div class="header">
        <h1>🎉 Selamat! PPDB Anda Diterima</h1>
    </div>
    
    {{-- Konten utama email --}}
    <div class="content">
        {{-- Salam pembuka dengan nama penerima --}}
        <p>Halo <strong>{{ $ppdb->nama_lengkap }}</strong>,</p>
        
        {{-- Pesan penerimaan --}}
        <p>Selamat! Kami mengucapkan terima kasih telah mendaftar di <strong>SMPN KUTIME</strong>. Dengan ini kami informasikan bahwa pendaftaran Anda telah <strong>DITERIMA</strong>.</p>
        
        {{-- Box informasi akun login --}}
        <div class="info-box">
            <p><span class="info-label">Nama:</span> {{ $ppdb->nama_lengkap }}</p>
            <p><span class="info-label">Email:</span> {{ $ppdb->email }}</p>
            <p><span class="info-label">Password:</span> {{ $password }}</p>
        </div>
        
        {{-- Ajakan untuk login --}}
        <p>Silakan login ke sistem dengan menggunakan informasi akun di atas:</p>
        
        {{-- Tombol login --}}
        <p style="text-align: center;">
            <a href="{{ route('login') }}" class="btn">Login Sekarang</a>
        </p>
        
        {{-- Catatan penting --}}
        <p><strong>Catatan:</strong></p>
        <ul>
            <li>Segera login dan ganti password Anda setelah pertama kali masuk.</li>
            <li>Simpan informasi akun ini dengan baik.</li>
            <li>Jika ada pertanyaan, silakan hubungi pihak sekolah.</li>
        </ul>
    </div>
    
    {{-- Footer email --}}
    <div class="footer">
        <p>Ini adalah email otomatis dari sistem PPDB SMPN KUTIME.</p>
        <p>&copy; {{ date('Y') }} SMPN KUTIME</p>
    </div>
</body>
</html>
