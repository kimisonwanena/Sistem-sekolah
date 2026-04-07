{{-- 
    ============================================================
    Halaman Sukses PPDB - SMPN KUTIME
    Tampilan setelah calon siswa berhasil提交 formulir pendaftaran
    ============================================================
--}}

<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="UTF-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PPDB SMPN_GOYAGE - Pendaftaran Berhasil</title>
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        {{-- Background gradient ungu --}}
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        {{-- Card keberhasilan --}}
        .success-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        {{-- Ikon sukses/ceklist --}}
        .success-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    {{-- Container card keberhasilan --}}
    <div class="success-card">
        {{-- Ikon ceklist besar warna hijau --}}
        <i class="fas fa-check-circle success-icon"></i>
        {{-- Judul keberhasilan --}}
        <h2 class="text-success">Pendaftaran Berhasil!</h2>
        {{-- Pesan terima kasih --}}
Terima kasih telah mendaftar di SMPN_GOYAGE.</p>
        
        {{-- Box informasi --}}
        <div class="alert alert-info mt-4">
            <i class="fas fa-info-circle"></i>
            <strong>Informasi:</strong><br>
            Data pendaftaran Anda telah berhasil submitted. 
            Tim sekolah akan memverifikasi data Anda dan menghubungi 
            melalui email/HP untuk informasi selanjutnya.
        </div>
        
        {{-- Tombol kembali ke halaman utama --}}
        <div class="mt-4">
            <a href="/" class="btn btn-primary">Kembali ke Halaman Utama</a>
        </div>
    </div>
    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
