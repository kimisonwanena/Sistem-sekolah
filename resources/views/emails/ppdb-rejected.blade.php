{{-- 
    ============================================================
    Template Email PPDB Ditolak - SMPN KUTIME
    Email ini dikirim ke calon siswa yang panggar ditolak
    ============================================================
--}}

<!DOCTYPE html>
<html>
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="utf-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi PPDB</title>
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
        {{-- Header email dengan warna merah --}}
        .header {
            background-color: #dc3545;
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
        {{-- Box informasi penolakan --}}
        .info-box {
            background-color: #fff;
            border: 1px solid #dc3545;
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
    </style>
</head>
<body>
    {{-- Header email --}}
    <div class="header">
        <h1>📋 Informasi Status PPDB</h1>
    </div>
    
    {{-- Konten utama email --}}
    <div class="content">
        {{-- Salam pembuka dengan nama penerima --}}
        <p>Halo <strong>{{ $ppdb->nama_lengkap }}</strong>,</p>
        
        {{-- Pesan penolakan --}}
        <p>Mohon maaf, setelah kami evaluasi, pendaftaran Anda di <strong>SMPN KUTIME</strong> <strong>BELUM DITERIMA</strong> pada periode ini.</p>
        
        {{-- Box alasan penolakan --}}
        <div class="info-box">
            <p><span class="info-label">Alasan Penolakan:</span></p>
            {{-- Menampilkan catatan/alasan penolakan dari admin --}}
            <p>{{ $ppdb->catatan }}</p>
        </div>
        
        {{-- Catatan untuk calon siswa --}}
        <p><strong>Catatan:</strong></p>
        <ul>
            <li>Jangan berkecil hati, masih ada kesempatan di periode berikutnya.</li>
            <li>Untuk informasi lebih lanjut, silakan hubungi pihak sekolah.</li>
            <li>Anda dapat mencoba lagi pada periode PPDB berikutnya.</li>
        </ul>
        
        {{-- Penutup email --}}
        <p>Terima kasih atas partisipasi Anda.</p>
    </div>
    
    {{-- Footer email --}}
    <div class="footer">
        <p>Ini adalah email otomatis dari sistem PPDB SMPN KUTIME.</p>
        <p>&copy; {{ date('Y') }} SMPN KUTIME</p>
    </div>
</body>
</html>
