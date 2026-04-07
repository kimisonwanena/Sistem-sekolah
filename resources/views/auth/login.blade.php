{{-- 
    ============================================================
    Halaman Login - SMPN KUTIME
    Halaman ini digunakan oleh user untuk masuk ke sistem
    Support: Admin, Guru, Siswa
    ============================================================
--}}

<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="UTF-8">
    {{-- Viewport responsif untuk berbagai ukuran layar --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMPN KUTIME</title>
    {{-- CSS Bootstrap 5 untuk styling --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome untuk ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        {{-- Background gradient biru ke hijau --}}
        body {
            background: linear-gradient(135deg, #092cc5 0%, rgb(12, 231, 67) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        {{-- Card login dengan bayangan --}}
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(18, 21, 204, 0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }
        {{-- Logo sekolah --}}
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h2 {
            color: #303138;
            font-weight: bold;
        }
        .logo p {
            color: #202024;
            font-size: 14px;
        }
    </style>
</head>
<body>
    {{-- Container utama card login --}}
    <div class="login-card">
        {{-- Logo dan nama sekolah --}}
        <div class="logo">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo SMPN KUTIME" class="mb-3" style="max-width: 100px; height: auto;">
            <h2>SMPN KUTIME</h2>
            <p>Sistem Informasi Sekolah</p>
        </div>
        
        {{-- Menampilkan pesan sukses jika ada dari session --}}
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        
        {{-- Menampilkan pesan error jika ada validasi gagal --}}
        @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
        @endif
        
        {{-- Form login --}}
        {{-- Method POST untuk keamanan data kredensial --}}
        <form method="POST" action="{{ route('login.post') }}" class="login-form">
            {{-- CSRF token untuk keamanan --}}
            @csrf
            
            {{-- Input email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            {{-- Input password --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            {{-- Tombol submit login --}}
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        
        {{-- Link ke halaman registrasi --}}
        <div class="text-center mt-3">
            <a href="{{ route('register.form') }}">Belum punya akun? Daftar</a>
        </div>
    </div>
</body>
</html>
