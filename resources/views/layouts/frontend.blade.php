{{-- 
    ============================================================
    Layout Utama Frontend - SMPN KUTIME
    Template utama untuk halaman depan website (tanpa login)
    Desain Modern dan Menarik
    ============================================================
--}}

<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="UTF-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Meta description untuk SEO --}}
    <meta name="description" content="SMPN KUTIME - Menyediakan pendidikan berkualitas untuk generasi masa depan">
    {{-- Judul halaman dinamis --}}
    <title>@yield('title', 'SMPN_GOYAGE - Sistem Informasi Sekolah')</title>
    
    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('images/123.jpg') }}">
    
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome untuk ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- Google Fonts: Poppins & Playfair Display --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    {{-- AOS Animation Library --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        {{-- ========================================
        CSS VARIABLES & ROOT STYLES
        ======================================== --}}
        :root {
            {{-- Primary Colors - Tema Ungu Modern --}}
--primary-color: #3B82F6;
            --primary-dark: #1D4ED8;
            --primary-light: #93C5FD;
            --secondary-color: #10B981;
            --secondary-dark: #059669;
            --accent-color: #F59E0B;
            --accent-light: #FCD34D;
            
            {{-- Neutral Colors --}}
            --dark-color: #1E293B;
--light-color: #111827;
            --dark-color: #F9FAFB;
            --gray-100: #1F2937;
            --gray-200: #374151;
            --gray-600: #9CA3AF;
            --gray-800: #F3F4F6;
            
            {{-- Gradient Colors --}}
--gradient-primary: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
            --gradient-success: linear-gradient(135deg, #10B981 0%, #059669 100%);
            --gradient-accent: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            --gradient-hero: linear-gradient(135deg, rgba(59, 130, 246, 0.95) 0%, rgba(29, 78, 216, 0.9) 100%);
            
            {{-- Shadows --}}
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.15);
            --shadow-xl: 0 20px 40px rgba(0,0,0,0.2);
            
            {{-- Border Radius --}}
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 20px;
            --radius-xl: 30px;
            --radius-full: 50%;
            
            {{-- Transitions --}}
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.5s ease;
        }
        
        {{-- ========================================
        BASE STYLES
        ======================================== --}}
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
body {
            font-family: 'Poppins', sans-serif;
            color: var(--gray-800);
            background: #111827;
            overflow-x: hidden;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            line-height: 1.2;
        }
        
        a {
            text-decoration: none;
            transition: var(--transition-normal);
        }
        
        img {
            max-width: 100%;
            height: auto;
        }
        
        {{-- ========================================
        NAVBAR STYLES - Modern Glassmorphism (Compact)
        ======================================== --}}
        .navbar {
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            padding: 8px 0;
            transition: var(--transition-normal);
        }
        
        .navbar.scrolled {
            padding: 5px 0;
            box-shadow: var(--shadow-md);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .navbar-brand img {
            width: 35px;
            height: 35px;
            object-fit: cover;
            border: 2px solid var(--primary-color);
        }
        
        .navbar-brand span {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link {
            font-weight: 500;
            color: white !important;
            padding: 6px 12px !important;
            border-radius: var(--radius-full);
            position: relative;
            transition: var(--transition-normal);
            font-size: 0.9rem;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: var(--transition-normal);
            border-radius: 2px;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .nav-link:hover::before {
            width: 60%;
        }
        
        .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 600;
        }
        
        .nav-link.active::before {
            width: 60%;
        }
        
        {{-- Login Button - Modern Style (Compact) --}}
        .btn-login {
            background: var(--gradient-primary);
            color: white !important;
            padding: 6px 18px;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.85rem;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
            transition: var(--transition-normal);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
        }
        
        {{-- Mobile Toggler --}}
        .navbar-toggler {
            border: none;
            padding: 8px;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        .navbar-toggler-icon {
            background-image: none;
            width: 30px;
            height: 24px;
            position: relative;
        }
        
        .navbar-toggler-icon::before,
        .navbar-toggler-icon::after,
        .navbar-toggler-icon span {
            content: '';
            position: absolute;
            width: 100%;
            height: 3px;
            background: var(--primary-color);
            border-radius: 3px;
            transition: var(--transition-normal);
        }
        
        .navbar-toggler-icon::before { top: 0; }
        .navbar-toggler-icon span { top: 50%; transform: translateY(-50%); }
        .navbar-toggler-icon::after { bottom: 0; }
        
        {{-- ========================================
        DROPDOWN MENU STYLES
        ======================================== --}}
        .dropdown-menu {
            border: none;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            padding: 10px;
            margin-top: 10px;
            background: rgba(30, 41, 59, 0.98);
            backdrop-filter: blur(10px);
            min-width: 180px;
        }
        
        .dropdown-item {
            color: white !important;
            padding: 10px 15px;
            border-radius: var(--radius-sm);
            font-weight: 500;
            transition: var(--transition-normal);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .dropdown-item:hover, .dropdown-item:focus {
            background: var(--primary-color);
            color: white !important;
            padding-left: 20px;
        }
        
        .dropdown-item i {
            width: 20px;
            text-align: center;
        }
        
        .dropdown-toggle::after {
            display: inline-block;
            margin-left: 6px;
            vertical-align: middle;
            content: "\f107";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            border: none;
            font-size: 0.8rem;
        }
        
        .dropdown-toggle.no-arrow::after {
            display: none;
        }
        
        .nav-item.dropdown {
            position: relative;
        }
        
        .nav-item.dropdown:hover .dropdown-menu {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        {{-- Mobile Dropdown Styles --}}
        .dropdown-menu-mobile {
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            padding: 10px;
            margin-top: 5px;
        }
        
        .dropdown-menu-mobile .dropdown-item {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .dropdown-menu-mobile .dropdown-item:last-child {
            border-bottom: none;
        }
        
        .dropdown-menu-mobile .dropdown-item:hover {
            padding-left: 20px;
        }
        
        .mobile-dropdown-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .mobile-dropdown-toggle::after {
            transition: transform 0.3s ease;
        }
        
        .mobile-dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }
        
        {{-- ========================================
        BUTTON STYLES
        ======================================== --}}
        .btn-primary-custom {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition-normal);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.4);
            color: white;
        }
        
        .btn-secondary-custom {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 12px 30px;
            border-radius: var(--radius-full);
            font-weight: 600;
            transition: var(--transition-normal);
        }
        
        .btn-secondary-custom:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .btn-accent-custom {
            background: var(--gradient-accent);
            color: var(--dark-color);
            border: none;
            padding: 14px 32px;
            border-radius: var(--radius-full);
            font-weight: 700;
            transition: var(--transition-normal);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }
        
        .btn-accent-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.4);
            color: var(--dark-color);
        }
        
        {{-- ========================================
        SECTION STYLES
        ======================================== --}}
        .section {
            padding: 60px 0;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 5px;
            background: var(--gradient-primary);
            border-radius: 5px;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: var(--gray-600);
            margin-bottom: 50px;
        }
        
        {{-- ========================================
        CARD STYLES - Modern & Attractive
        ======================================== --}}
.custom-card {
            background: var(--gray-800);
            border: 1px solid var(--gray-700);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: var(--transition-normal);
            box-shadow: var(--shadow-md);
            color: var(--gray-200);
        }
        
        .custom-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
        }
        
        .custom-card .card-body {
            padding: 30px;
        }
        
        {{-- Feature Box --}}
        .feature-box {
            text-align: center;
            padding: 40px 30px;
            background: #059669;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            transition: var(--transition-normal);
            position: relative;
            overflow: hidden;
            border: 1px solid #047857;
        }
        
        .feature-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: var(--transition-normal);
        }
        
        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
        }
        
        .feature-box:hover::before {
            transform: scaleX(1);
        }
        
        .feature-box i {
            font-size: 3.5rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 25px;
            display: inline-block;
        }
        
        .feature-box h4 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: white;
        }
        
        .feature-box p {
            color: #e0e0e0;
            font-size: 0.95rem;
            margin-bottom: 0;
        }
        
        {{-- ========================================
        GALLERY STYLES
        ======================================== --}}
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: var(--radius-lg);
            margin-bottom: 25px;
            cursor: pointer;
        }
        
        .gallery-item img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: var(--transition-slow);
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(37, 99, 235, 0.9));
            padding: 30px 20px 20px;
            transform: translateY(100%);
            transition: var(--transition-normal);
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        
        .gallery-overlay h5 {
            color: white;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .gallery-overlay i {
            color: var(--accent-color);
        }
        
        {{-- ========================================
        FOOTER STYLES - Modern & Complete
        ======================================== --}}
        .footer {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #e2e8f0;
            padding: 80px 0 30px;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }
        
        .footer h5 {
            color: var(--accent-light);
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .footer h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 3px;
        }
        
        .footer p {
            color: #94a3b8;
            line-height: 1.8;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: #cbd5e1;
            transition: var(--transition-normal);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .footer-links a:hover {
            color: var(--accent-color);
            padding-left: 10px;
        }
        
        .footer-links a i {
            font-size: 0.8rem;
            color: var(--primary-color);
        }
        
        {{-- Contact Info in Footer --}}
        .contact-info {
            list-style: none;
            padding: 0;
        }
        
        .contact-info li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
            color: #cbd5e1;
        }
        
        .contact-info li i {
            color: var(--primary-color);
            font-size: 1.1rem;
            margin-top: 4px;
        }
        
        {{-- Social Icons --}}
        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        
        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: var(--radius-full);
            transition: var(--transition-normal);
        }
        
        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        }
        
        {{-- Footer Bottom --}}
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            margin-top: 50px;
        }
        
        .footer-bottom p {
            margin: 0;
            color: #94a3b8;
            font-size: 0.95rem;
        }
        
        {{-- ========================================
        PAGE HEADER STYLES
        ======================================== --}}
        .page-header {
            background: var(--gradient-hero),
            url('{{ asset("images/sekolah.jpg") }}') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            padding: 140px 0 80px;
            position: relative;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(37, 99, 235, 0.3);
        }
        
        .page-header .container {
            position: relative;
            z-index: 1;
        }
        
        .page-header h1 {
            color: white;
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        
        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
        }
        
        .breadcrumb-custom {
            background: transparent;
            padding: 0;
            margin: 0;
        }
        
        .breadcrumb-custom .breadcrumb-item,
        .breadcrumb-custom .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
        }
        
        .breadcrumb-custom .breadcrumb-item.active {
            color: white;
            font-weight: 600;
        }
        
        .breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.6);
        }
        
        {{-- ========================================
        BADGE STYLES
        ======================================== --}}
        .badge-custom {
            padding: 8px 16px;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-primary-custom {
            background: var(--gradient-primary);
            color: white;
        }
        
        .badge-success-custom {
            background: var(--gradient-success);
            color: white;
        }
        
        .badge-accent-custom {
            background: var(--gradient-accent);
            color: var(--dark-color);
        }
        
        {{-- ========================================
        ANIMATIONS
        ======================================== --}}
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        {{-- ========================================
        CONTAINER - Lebih lebar (standar Bootstrap XL)
        ======================================== --}}
        .container {
            max-width: 1140px !important;
        }
        
        .main-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            min-height: 100vh;
        }
        
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            font-size: 2.5rem;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            margin-bottom: 50px;
        }
        
        {{-- ========================================
        RESPONSIVE STYLES
        ======================================== --}}
        @media (max-width: 991px) {
            .navbar-collapse {
                background: white;
                padding: 20px;
                border-radius: var(--radius-lg);
                margin-top: 15px;
                box-shadow: var(--shadow-lg);
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 767px) {
            .section {
                padding: 35px 0;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .section-subtitle {
                margin-bottom: 35px;
            }
            
            .feature-box {
                padding: 30px 20px;
            }
            
            .feature-box i {
                font-size: 2.5rem;
            }
            
            .gallery-item img {
                height: 220px;
            }
            
            .footer {
                padding: 60px 0 25px;
            }
            
            .social-icons {
                justify-content: flex-start;
            }
        }
        
        {{-- ========================================
        UTILITY CLASSES
        ======================================== --}}
        .text-gradient {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .bg-gradient-primary {
            background: var(--gradient-primary);
        }
        
        .shadow-custom {
            box-shadow: var(--shadow-lg);
        }
        
        .rounded-custom {
            border-radius: var(--radius-lg);
        }
        
        {{-- Style tambahan dari halaman anak --}}
        @yield('style')
    </style>
</head>
<body>

{{-- Navbar: Menu navigasi utama --}}
<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNavbar">
    <div class="container">
        {{-- Logo dan nama sekolah --}}
        <a class="navbar-brand" href="{{ route('beranda') }}">
            <img src="{{ asset('images/123.jpg') }}" alt="Logo SMPN_GOYAGE">
            <span>SMPN_GOYAGE</span>
        </a>
        
        {{-- Tombol hamburger untuk mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        {{-- Menu navigasi --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                {{-- Link Beranda --}}
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">
                        <i class="fas fa-house me-1 d-lg-none"></i> Beranda
                    </a>
                </li>
                
                {{-- Link Profil --}}
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">
                        <i class="fas fa-user-school me-1 d-lg-none"></i> Profil
                    </a>
                </li>
                
                {{-- Dropdown Menu: Informasi (Berita, Galeri, Layanan) --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="informasiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-info-circle me-1 d-lg-none"></i> Informasi
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="informasiDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('berita') }}">
                                <i class="fas fa-newspaper"></i> Berita
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('galeri') }}">
                                <i class="fas fa-images"></i> Galeri
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('layanan') }}">
                                <i class="fas fa-hand-holding-heart"></i> Layanan
                            </a>
                        </li>
                    </ul>
                </li>
                
                {{-- Link PPDB --}}
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('ppdb*') ? 'active' : '' }}" href="{{ route('ppdb.form') }}">
                        <i class="fas fa-graduation-cap me-1 d-lg-none"></i> PPDB
                    </a>
                </li>
                
                {{-- Link Profil --}}
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('profil*') ? 'active' : '' }}" href="{{ route('profil') }}">
                        <i class="fas fa-user-school me-1 d-lg-none"></i> Profil
                    </a>
                </li>
                
                {{-- Link Kontak --}}
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('kontak*') ? 'active' : '' }}" href="{{ route('kontak') }}">
                        <i class="fas fa-phone-alt me-1 d-lg-none"></i> Kontak
                    </a>
                </li>
                
                {{-- Dropdown Menu: KEGIATAN (OSIS, Kesiswaan, Ekstrakurikuler) --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="kegiatansDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-users me-1 d-lg-none"></i> KEGIATAN
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="kegiatansDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('osis') }}">
                                <i class="fas fa-user-tie"></i> OSIS
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('kesiswaan') }}">
                                <i class="fas fa-users"></i> Kesiswaan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('ekstrakurikuler') }}">
                                <i class="fas fa-running"></i> Ekstrakurikuler
                            </a>
                        </li>
                    </ul>
                </li>
                
                {{-- Tombol Login --}}
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a class="nav-link btn-login" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Main Content: Konten utama halaman --}}
<div class="main-wrapper">
    <main>
        @yield('content')
    </main>
</div>

{{-- Footer: Bagian bawah halaman --}}
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            {{-- Kolom: Tentang sekolah --}}
            <div class="col-lg-4">
                <h5>Tentang SMPN_GOYAGE</h5>
                <p class="mb-4">Menyediakan pendidikan berkualitas untuk generasi masa depan dengan fokus pada akademik dan karakter. Kami berkomitmen untuk mencetak siswa yang berakhlak mulia, kreatif, dan siap menghadapi tantangan global.</p>
                {{-- Ikon media sosial --}}
                <div class="social-icons">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            {{-- Kolom: Menu Utama --}}
            <div class="col-lg-2 col-md-4">
                <h5>Menu</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('profil') }}"><i class="fas fa-chevron-right"></i> Profil</a></li>
                    <li><a href="{{ route('berita') }}"><i class="fas fa-chevron-right"></i> Berita</a></li>
                    <li><a href="{{ route('galeri') }}"><i class="fas fa-chevron-right"></i> Galeri</a></li>
                    <li><a href="{{ route('profil') }}"><i class="fas fa-chevron-right"></i> Profil</a></li>
                    <li><a href="{{ route('kontak') }}"><i class="fas fa-chevron-right"></i> Kontak</a></li>
                </ul>
            </div>
            
            {{-- Kolom: Layanan --}}
            <div class="col-lg-3 col-md-4">
                <h5>Layanan</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('ppdb.form') }}"><i class="fas fa-chevron-right"></i> PPDB Online</a></li>
                    <li><a href="{{ route('layanan') }}"><i class="fas fa-chevron-right"></i> E-Learning</a></li>
<li><a href="{{ route('layanan') }}"><i class="fas fa-chevron-right"></i> Perpustakaan</a></li>
            <li><a href="{{ route('ekstrakurikuler') }}"><i class="fas fa-chevron-right"></i> Ekstrakurikuler</a></li>
                    <li><a href="{{ route('login') }}"><i class="fas fa-chevron-right"></i> Portal Siswa</a></li>
                </ul>
            </div>
            
            {{-- Kolom: Hubungi Kami --}}
            <div class="col-lg-3 col-md-4">
                <h5>Hubungi Kami</h5>
                <ul class="contact-info">
                    <li><i class="fas fa-map-marker-alt"></i> Jl. Pendidikan No. 123, Jakarta</li>
                    <li><i class="fas fa-phone"></i> (021) 123-4567</li>
                    <li><i class="fas fa-envelope"></i> info@smpngoyage.sch.id</li>
                </ul>
            </div>
        </div>
        
        {{-- Footer Bottom --}}
        <div class="footer-bottom">
            <div class="row">
                <div class="col-12 text-center">
                    <p>&copy; 2024 SMPN_GOYAGE. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
{{-- AOS Animation JS --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

{{-- Custom JavaScript --}}
<script>
// Initialize AOS
AOS.init({
    duration: 1000,
    once: true,
    offset: 100
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Counter animation for statistics
function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    function updateCounter() {
        start += increment;
        if (start < target) {
            element.textContent = Math.floor(start);
            requestAnimationFrame(updateCounter);
        } else {
            element.textContent = target;
        }
    }
    
    updateCounter();
}

// Initialize counters when they come into view
const observerOptions = {
    threshold: 0.5,
    rootMargin: '0px'
};

const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
            const target = parseInt(entry.target.textContent);
            animateCounter(entry.target, target);
            entry.target.classList.add('counted');
        }
    });
}, observerOptions);

// Observe all stat numbers
document.addEventListener('DOMContentLoaded', function() {
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(number => {
        counterObserver.observe(number);
    });
});
</script>

</body>
</html>
            
