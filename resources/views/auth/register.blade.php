{{-- 
    ============================================================
    Halaman Registrasi - SMPN KUTIME
    Halaman ini digunakan oleh user untuk membuat akun baru
    ============================================================
--}}

<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="UTF-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SMPN KUTIME</title>
    {{-- CSS Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        {{-- Background gradient ungu --}}
        body {
            background: linear-gradient(135deg, #111213 0%, #121014 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        {{-- Card registrasi --}}
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        {{-- Logo/header --}}
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h2 {
            color: #333;
            font-weight: bold;
        }
        .logo p {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    {{-- Container card registrasi --}}
    <div class="register-card">
        {{-- Header logo dan judul --}}
        <div class="logo">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo SMPN KUTIME" class="mb-3" style="max-width: 100px; height: auto;">
            <h2>Daftar Akun</h2>
            <p>SMPN KUTIME</p>
        </div>
        
        {{-- Menampilkan error validasi jika ada --}}
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                {{-- Loop menampilkan semua error --}}
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        {{-- Form registrasi --}}
        {{-- Method POST untuk mengirim data ke server --}}
        <form method="POST" action="{{ route('register') }}">
            {{-- CSRF token keamanan --}}
            @csrf
            
            {{-- Input Nama Lengkap --}}
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            
            {{-- Input Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            {{-- Input Password --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            {{-- Input Konfirmasi Password --}}
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>
            
            {{-- Input NIS (hanya untuk siswa) --}}
            <div class="mb-3" id="nis_field" style="display: none;">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" id="nis" name="nis">
                <small class="text-muted">Masukkan NIS Anda untuk verifikasi data</small>
            </div>
            
            {{-- Select Role (Peran) --}}
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="guru">Guru</option>
                    <option value="siswa">Siswa</option>
                </select>
                <small class="text-muted">Catatan: Akun Anda akan diverifikasi oleh admin sebelum dapat login.</small>
            </div>
            
            {{-- Tombol submit --}}
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>
        
        {{-- Link ke halaman login jika sudah punya akun --}}
        <div class="text-center mt-3">
            <a href="{{ route('login') }}">Sudah punya akun? Login</a>
        </div>
    </div>
    
    {{-- Script untuk menampilkan/hide field NIS berdasarkan role --}}
    <script>
        document.getElementById('role').addEventListener('change', function() {
            var nisField = document.getElementById('nis_field');
            var nisInput = document.getElementById('nis');
            
            if (this.value === 'siswa') {
                nisField.style.display = 'block';
                nisInput.setAttribute('required', 'required');
            } else {
                nisField.style.display = 'none';
                nisInput.removeAttribute('required');
                nisInput.value = '';
            }
        });
    </script>
</body>
</html>
