<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SMPN_GOYAGE - Sistem Informasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('{{ asset("images/sekolah.jpg") }}') no-repeat center center;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #ecfdf5;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }

        .video-section {
            background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
            padding: 60px 0;
        }

        .video-container {
            max-width: 800px;
            margin: 0 auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .video-container video {
            width: 100%;
            display: block;
        }

        .video-overlay {
            position: relative;
        }

        .play-btn {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 auto;
        }

        .play-btn:hover {
            transform: scale(1.1);
            background: white;
        }

        .play-btn i {
            color: #10b981;
            font-size: 30px;
            margin-left: 5px;
        }

        .features-section {
            padding: 60px 0;
            background: #f8f9fa;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-icon i {
            color: white;
            font-size: 30px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }
    </style>
</head>
<body>

<div class="hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center mb-5">
                <h1 class="text-white display-4 fw-bold">SMPN KUTIME</h1>
                <p class="text-white lead">Sistem Informasi Sekolah</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="login-card">
                    <!-- LOGO SEKOLAH -->
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/logo.jpg') }}" 
                             alt="Logo Sekolah"
                             width="100"
                             class="mb-3">
                        <h3>Login</h3>
                    </div>

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>

                    </form>

                    <div class="text-center mt-3">
                        <small>Belum punya akun? <a href="/register">Daftar</a></small>
                    </div>

                    <div class="text-center mt-2">
                        <small>PPDB? <a href="/ppdb">Klik Disini</a></small>
                    </div>

                </div>
            </div>
        </div>

        <!-- Video Section - Dipindahkan ke dalam hero -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="video-container video-overlay">
                    <!-- YouTube Video Embed -->
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.youtube.com/embed/xz4UsXQh3j8?start=40" 
                            title="YouTube video" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold">Fitur Sistem</h2>
                <p class="text-muted">Fasilitas yang tersedia di SMPN KUTIME</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h5>E-Learning</h5>
                    <p class="text-muted">Akses materi pembelajaran secara online kapan saja</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h5>Absensi Digital</h5>
                    <p class="text-muted">Pencatatan absensi siswa dan guru secara digital</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h5>Nilai Online</h5>
                    <p class="text-muted">Pencatatan dan nilai siswa secara real-time</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleVideo() {
        var video = document.getElementById('schoolVideo');
        if (video.paused) {
            video.play();
        } else {
            video.pause();
        }
    }
</script>
</body>
</html>



