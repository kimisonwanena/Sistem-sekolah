


<?php $__env->startSection('title', 'SMA Negeri Karubaga - Sekolah Menengah Atas Unggulan'); ?>

<?php $__env->startPush('styles'); ?>
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('style'); ?>
<style>
/* ===== GLOBAL STYLES ===== */
:root {
    /* TEMA WARNA BIRU PROFESIONAL (Default) */
    --primary-color: #1e40af;
    --secondary-color: #fbbf24;
    --accent-color: #10b981;
    --dark-color: #1e293b;
    --light-color: #f8fafc;
    --gradient-primary: linear-gradient(135deg, #1e40af, #3b82f6);
    --gradient-secondary: linear-gradient(135deg, #fbbf24, #f59e0b);
    --gradient-accent: linear-gradient(135deg, #10b981, #059669);
    --shadow-light: 0 4px 6px rgba(0, 0, 0, 0.05);
    --shadow-medium: 0 10px 25px rgba(0, 0, 0, 0.1);
    --shadow-heavy: 0 20px 40px rgba(0, 0, 0, 0.15);
}

/* ===== PILIHAN TEMA WARNA ALTERNATIF ===== */
/* Uncomment salah satu tema di bawah untuk mengubah warna website */

/* TEMA 1: HIJAU ALAM & PENDIDIKAN */
/*
:root {
    --primary-color: #059669;
    --secondary-color: #fbbf24;
    --accent-color: #3b82f6;
    --dark-color: #1e293b;
    --light-color: #f0fdf4;
    --gradient-primary: linear-gradient(135deg, #059669, #10b981);
    --gradient-secondary: linear-gradient(135deg, #fbbf24, #f59e0b);
    --gradient-accent: linear-gradient(135deg, #3b82f6, #1e40af);
}
*/

/* TEMA 2: UNGU MODERN & ELEGAN */
/*
:root {
    --primary-color: #7c3aed;
    --secondary-color: #fbbf24;
    --accent-color: #10b981;
    --dark-color: #1e293b;
    --light-color: #faf5ff;
    --gradient-primary: linear-gradient(135deg, #7c3aed, #8b5cf6);
    --gradient-secondary: linear-gradient(135deg, #fbbf24, #f59e0b);
    --gradient-accent: linear-gradient(135deg, #10b981, #059669);
}
*/

/* TEMA 3: MERAH MAROON KLASIK */
/*
:root {
    --primary-color: #dc2626;
    --secondary-color: #fbbf24;
    --accent-color: #10b981;
    --dark-color: #1e293b;
    --light-color: #fef2f2;
    --gradient-primary: linear-gradient(135deg, #dc2626, #ef4444);
    --gradient-secondary: linear-gradient(135deg, #fbbf24, #f59e0b);
    --gradient-accent: linear-gradient(135deg, #10b981, #059669);
}
*/

/* TEMA 4: ORANGE ENERGIK */
/*
:root {
    --primary-color: #ea580c;
    --secondary-color: #fbbf24;
    --accent-color: #10b981;
    --dark-color: #1e293b;
    --light-color: #fff7ed;
    --gradient-primary: linear-gradient(135deg, #ea580c, #f97316);
    --gradient-secondary: linear-gradient(135deg, #fbbf24, #f59e0b);
    --gradient-accent: linear-gradient(135deg, #10b981, #059669);
}
*/

/* TEMA 5: TEAL SEGAR */
/*
:root {
    --primary-color: #0d9488;
    --secondary-color: #fbbf24;
    --accent-color: #3b82f6;
    --dark-color: #1e293b;
    --light-color: #f0fdfa;
    --gradient-primary: linear-gradient(135deg, #0d9488, #14b8a6);
    --gradient-secondary: linear-gradient(135deg, #fbbf24, #f59e0b);
    --gradient-accent: linear-gradient(135deg, #3b82f6, #1e40af);
}
*/
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #374151;
}

/* ===== CONTAINER & LAYOUT ENHANCEMENT ===== */
.container {
    max-width: 1800px !important; /* Membuat website jauh lebih lebar */
    padding: 0 30px;
}

.container-fluid {
    max-width: 1920px !important;
    margin: 0 auto;
    padding: 0 40px;
}

/* ===== RESPONSIVE LAYOUT ===== */
@media (min-width: 1200px) {
    .container {
        max-width: 1600px !important;
        padding: 0 40px;
    }
}

@media (min-width: 1400px) {
    .container {
        max-width: 1700px !important;
        padding: 0 50px;
    }
}

@media (min-width: 1600px) {
    .container {
        max-width: 1800px !important;
        padding: 0 60px;
    }
}

/* ===== WIDE LAYOUT FOR LARGE SCREENS ===== */
@media (min-width: 1920px) {
    .container {
        max-width: 1900px !important;
        padding: 0 80px;
    }
    
    .container-fluid {
        max-width: 2000px !important;
        padding: 0 100px;
    }
}

/* ===== HERO SECTION ===== */
.hero-section {
    background: 
        linear-gradient(rgba(30, 64, 175, 0.6), rgba(30, 64, 175, 0.4)),
        url('/images/sekolah.jpg') center center/cover no-repeat;
    background-attachment: fixed; /* Parallax effect */
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    position: relative;
    overflow: hidden;
    min-height: 100vh;
    display: flex;
    align-items: center;
    width: 100%;
}

/* ===== MOBILE RESPONSIVE BACKGROUND ===== */
@media (max-width: 768px) {
    .hero-section {
        background-attachment: scroll; /* Disable parallax on mobile for better performance */
        background-size: cover;
        background-position: center center;
    }
    
    .container {
        max-width: 100% !important;
        padding: 0 15px;
    }
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(251, 191, 36, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 60%, rgba(16, 185, 129, 0.05) 0%, transparent 50%);
}

.hero-section::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 200%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
    animation: shimmer 20s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

.hero-badge {
    background: var(--gradient-primary);
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: var(--shadow-medium);
    display: inline-block;
    margin-bottom: 2rem;
}

.hero-title {
    font-size: 4.5rem;
    font-weight: 900;
    color: var(--secondary-color);
    text-shadow: 0 4px 20px rgba(251, 191, 36, 0.3);
    line-height: 1.1;
    margin-bottom: 1.5rem;
}

.hero-subtitle {
    font-size: 1.3rem;
    color: rgba(255,255,255,0.9);
    font-weight: 400;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.hero-stats {
    display: flex;
    gap: 3rem;
    margin-bottom: 3rem;
}

.hero-stat {
    text-align: center;
}

.hero-stat-number {
    font-size: 2.5rem;
    font-weight: 900;
    color: var(--secondary-color);
    display: block;
    margin-bottom: 0.5rem;
}

.hero-stat-label {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hero-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-hero-primary {
    background: var(--gradient-secondary);
    color: var(--dark-color);
    padding: 16px 32px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    box-shadow: var(--shadow-medium);
    transition: all 0.3s ease;
}

.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-heavy);
    color: var(--dark-color);
}

.btn-hero-secondary {
    background: transparent;
    color: white;
    padding: 16px 32px;
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.btn-hero-secondary:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.5);
    color: white;
    transform: translateY(-3px);
}

.hero-image {
    max-width: 400px;
    border-radius: 50%;
    border: 6px solid rgba(251, 191, 36, 0.3);
    box-shadow: 0 30px 60px rgba(0,0,0,0.3);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    25% { transform: translateY(-20px) rotate(1deg); }
    50% { transform: translateY(-10px) rotate(0deg); }
    75% { transform: translateY(-25px) rotate(-1deg); }
}

/* ===== SECTION STYLES ===== */
.section {
    padding: 100px 0;
}

.section-header {
    text-align: center;
    margin-bottom: 80px;
}

.section-title {
    font-size: 3rem;
    font-weight: 800;
    color: var(--dark-color);
    margin-bottom: 1rem;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: var(--gradient-primary);
    border-radius: 2px;
}

.section-subtitle {
    font-size: 1.2rem;
    color: #6b7280;
    max-width: 600px;
    margin: 0 auto;
}

/* ===== STATS SECTION ===== */
.stats-section {
    background: var(--light-color);
}

.stat-card {
    background: white;
    padding: 50px 30px;
    border-radius: 20px;
    text-align: center;
    box-shadow: var(--shadow-light);
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-medium);
}

.stat-icon {
    font-size: 3rem;
    margin-bottom: 1.5rem;
    color: var(--primary-color);
}

.stat-number {
    font-size: 3rem;
    font-weight: 900;
    color: var(--dark-color);
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 1.1rem;
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 0.5rem;
}

.stat-description {
    font-size: 0.9rem;
    color: #9ca3af;
}

/* ===== NEWS SECTION ===== */
.news-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    transition: all 0.3s ease;
    height: 100%;
}

.news-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-medium);
}

.news-image {
    height: 200px;
    background: var(--gradient-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
}

.news-content {
    padding: 30px;
}

.news-badge {
    background: var(--gradient-secondary);
    color: var(--dark-color);
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
    margin-bottom: 1rem;
}

.news-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 1rem;
    line-height: 1.4;
}

.news-excerpt {
    color: #6b7280;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9rem;
    color: #9ca3af;
}

.btn-read-more {
    background: var(--gradient-primary);
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    transition: all 0.3s ease;
}

.btn-read-more:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-medium);
    color: white;
}

/* ===== FACILITIES SECTION ===== */
.facilities-section {
    background: var(--light-color);
}

.facility-card {
    background: white;
    padding: 40px 30px;
    border-radius: 20px;
    text-align: center;
    box-shadow: var(--shadow-light);
    transition: all 0.3s ease;
    height: 100%;
}

.facility-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-medium);
}

.facility-icon {
    width: 80px;
    height: 80px;
    background: var(--gradient-accent);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
    transition: all 0.3s ease;
}

.facility-card:hover .facility-icon {
    transform: scale(1.1) rotate(360deg);
}

.facility-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 1rem;
}

.facility-description {
    color: #6b7280;
    line-height: 1.6;
}

/* ===== TEACHERS SECTION ===== */
.teacher-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    transition: all 0.3s ease;
    text-align: center;
}

.teacher-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-medium);
}

.teacher-image {
    height: 250px;
    background: var(--gradient-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 4rem;
    position: relative;
    overflow: hidden;
}

.teacher-content {
    padding: 25px;
}

.teacher-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 0.5rem;
}

.teacher-subject {
    color: var(--primary-color);
    font-weight: 600;
    margin-bottom: 1rem;
}

.teacher-bio {
    color: #6b7280;
    font-size: 0.9rem;
    line-height: 1.5;
}

/* ===== GALLERY SECTION ===== */
.gallery-section {
    background: var(--light-color);
}

.gallery-item {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    transition: all 0.3s ease;
    position: relative;
    height: 250px;
    background: var(--gradient-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
}

.gallery-item:hover {
    transform: scale(1.05);
    box-shadow: var(--shadow-medium);
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}

/* ===== CTA SECTION ===== */
.cta-section {
    background: var(--gradient-primary);
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff10" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
}

.cta-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
}

.cta-subtitle {
    font-size: 1.3rem;
    margin-bottom: 3rem;
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta-primary {
    background: var(--gradient-secondary);
    color: var(--dark-color);
    padding: 18px 40px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.2rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    box-shadow: var(--shadow-medium);
    transition: all 0.3s ease;
}

.btn-cta-primary:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-heavy);
    color: var(--dark-color);
}

.btn-cta-secondary {
    background: transparent;
    color: white;
    padding: 18px 40px;
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.2rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.btn-cta-secondary:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.5);
    color: white;
    transform: translateY(-3px);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hero-title {
        font-size: 3rem;
    }
    
    .hero-stats {
        gap: 1.5rem;
    }
    
    .hero-stat-number {
        font-size: 2rem;
    }
    
    .section-title {
        font-size: 2.5rem;
    }
    
    .hero-buttons,
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-hero-primary,
    .btn-hero-secondary,
    .btn-cta-primary,
    .btn-cta-secondary {
        width: 100%;
        max-width: 300px;
    }
}

/* ===== ANIMATIONS ===== */
.fade-in-up {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.fade-in-up.animate {
    opacity: 1;
    transform: translateY(0);
}

.scale-in {
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.6s ease;
}

.scale-in.animate {
    opacity: 1;
    transform: scale(1);
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

.hero-title {
    font-size: 4.5rem;
    font-weight: 900;
    color: #fbbf24;
    text-shadow: 0 4px 20px rgba(251, 191, 36, 0.3);
    animation: fadeInUp 1.2s ease;
    line-height: 1.1;
    margin-bottom: 1rem;
}

.hero-title i {
    color: #fbbf24;
    margin-right: 1rem;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-subtitle {
    font-size: 1.2rem;
    color: rgba(255,255,255,0.9);
    font-weight: 400;
    line-height: 1.6;
    margin-bottom: 2rem;
    animation: fadeInUp 1.2s ease 0.3s both;
}

.hero-stats-mini {
    display: flex;
    gap: 2rem;
    margin-bottom: 2.5rem;
    animation: fadeInUp 1.2s ease 0.5s both;
}

.hero-stat-item {
    text-align: center;
    color: white;
}

.hero-stat-number {
    font-size: 2rem;
    font-weight: 900;
    color: #fbbf24;
    display: block;
    margin-bottom: 0.25rem;
}

.hero-stat-label {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hero-image {
    animation: float 4s ease-in-out infinite;
    border: 4px solid rgba(251, 191, 36, 0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    backdrop-filter: blur(10px);
    position: relative;
    max-width: 350px;
}

.hero-image::before {
    content: '';
    position: absolute;
    top: -8px;
    left: -8px;
    right: -8px;
    bottom: -8px;
    background: linear-gradient(45deg, #fbbf24, #3b82f6, #8b5cf6, #ec4899);
    border-radius: 50%;
    z-index: -1;
    opacity: 0.3;
    animation: rotate 20s linear infinite;
}
    bottom: -10px;
    background: linear-gradient(45deg, #f59e0b, #db2777, #7c3aed, #1e40af);
    border-radius: 50%;
    z-index: -1;
    opacity: 0.4;
    animation: rotate 25s linear infinite;
}
    bottom: -10px;
    background: linear-gradient(45deg, #3b82f6, #8b5cf6, #ec4899, #f59e0b);
    border-radius: 50%;
    z-index: -1;
    opacity: 0.3;
    animation: rotate 20s linear infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    25% { transform: translateY(-15px) rotate(1deg); }
    50% { transform: translateY(-10px) rotate(0deg); }
    75% { transform: translateY(-20px) rotate(-1deg); }
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.hero-btn {
    border-radius: 50px;
    padding: 18px 45px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: none;
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.6s;
}

.hero-btn:hover::before {
    left: 100%;
}

.hero-btn:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

/* Statistik Cards Enhanced - New Colors */
.stat-card {
    background: linear-gradient(135deg, #ffffff 0%, #fef3c7 100%);
    border-radius: 25px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 15px 35px rgba(245, 158, 11, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(251, 191, 36, 0.2);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #f59e0b, #db2777, #7c3aed, #1e40af);
    transform: scaleX(0);
    transition: transform 0.5s ease;
}

.stat-card::after {
    content: '';
    position: absolute;
    top: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, rgba(245, 158, 11, 0.1), rgba(219, 39, 119, 0.1));
    border-radius: 50%;
    transform: scale(0);
    transition: transform 0.3s ease;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-card:hover::after {
    transform: scale(1);
}

.stat-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 25px 50px rgba(245, 158, 11, 0.2);
}

.stat-icon {
    font-size: 3.5rem;
    margin-bottom: 25px;
    display: inline-block;
    animation: bounce 3s infinite;
    position: relative;
    z-index: 2;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-10px); }
    60% { transform: translateY(-5px); }
}

.stat-number {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(45deg, #f59e0b, #db2777, #7c3aed);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
    position: relative;
    z-index: 2;
}

.stat-card h5 {
    color: #374151;
    font-weight: 600;
    margin-bottom: 8px;
    position: relative;
    z-index: 2;
}

.stat-card small {
    position: relative;
    z-index: 2;
}

/* Pengumuman Cards Enhanced - New Colors */
.pengumuman-card {
    background: linear-gradient(135deg, #ffffff 0%, #fef3c7 100%);
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(245, 158, 11, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    height: 100%;
    border: 1px solid rgba(251, 191, 36, 0.2);
    position: relative;
}

.pengumuman-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #f59e0b, #db2777, #7c3aed);
    transform: scaleX(0);
    transition: transform 0.5s ease;
}

.pengumuman-card:hover::before {
    transform: scaleX(1);
}

.pengumuman-card:hover {
    transform: translateY(-15px) scale(1.03);
    box-shadow: 0 25px 50px rgba(245, 158, 11, 0.2);
}

.pengumuman-badge {
    background: linear-gradient(45deg, #f59e0b, #db2777);
    color: white;
    padding: 10px 18px;
    border-radius: 25px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.pengumuman-card .card-title {
    color: #1e293b;
    font-size: 1.1rem;
    line-height: 1.4;
}

.pengumuman-card .card-text {
    color: #64748b;
    line-height: 1.6;
}

.pengumuman-card .btn {
    background: linear-gradient(45deg, #f59e0b, #db2777);
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.pengumuman-card .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
}

/* Fasilitas & Layanan Enhanced - New Colors */
.fasilitas-card {
    background: linear-gradient(135deg, #ffffff 0%, #ecfdf5 100%);
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(16, 185, 129, 0.1);
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.fasilitas-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(16, 185, 129, 0.15);
}

.fasilitas-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(45deg, #10b981, #059669);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 2rem;
    color: white;
    transition: all 0.3s ease;
}

.fasilitas-card:hover .fasilitas-icon {
    transform: rotate(360deg) scale(1.1);
}

/* Galeri Enhanced */
.galeri-item {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    cursor: pointer;
}

.galeri-item:hover {
    transform: scale(1.05);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.galeri-item img {
    transition: all 0.5s ease;
}

.galeri-item:hover img {
    transform: scale(1.1);
}

.galeri-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.galeri-item:hover .galeri-overlay {
    transform: translateY(0);
}

/* CTA Section Enhanced - New Colors */
.cta-section {
    background: linear-gradient(135deg, #0f172a 0%, #1e40af 25%, #7c3aed 50%, #db2777 75%, #f59e0b 100%);
    position: relative;
    overflow: hidden;
}

.cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff15" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
}

/* Teacher Card Enhanced */
.teacher-card {
    transition: all 0.3s ease;
    background: white;
}

.teacher-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.teacher-card img {
    transition: all 0.3s ease;
}

.teacher-card:hover img {
    transform: scale(1.05);
}

/* Empty State Enhanced */
.empty-state {
    padding: 60px 20px;
    text-align: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    border: 2px dashed #dee2e6;
}

.empty-state i {
    opacity: 0.5;
}

/* Scroll Indicator */
.scroll-indicator {
    width: 50px;
    height: 50px;
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.scroll-indicator:hover {
    border-color: #fbbf24;
    background: rgba(251, 191, 36, 0.1);
}

/* Section Dividers */
.section-divider {
    height: 100px;
    background: linear-gradient(45deg, #f8fafc 0%, #e2e8f0 50%, #f8fafc 100%);
    position: relative;
    overflow: hidden;
}

.section-divider::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 200%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
    animation: shimmer 8s infinite;
}

/* Enhanced Animations */
@keyframes slideInFromLeft {
    0% {
        transform: translateX(-100%);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideInFromRight {
    0% {
        transform: translateX(100%);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes zoomIn {
    0% {
        transform: scale(0.5);
        opacity: 0;
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

/* Loading Animation */
.loading-dots {
    display: inline-block;
}

.loading-dots::after {
    content: '';
    animation: dots 2s infinite;
}

@keyframes dots {
    0%, 20% { content: ''; }
    40% { content: '.'; }
    60% { content: '..'; }
    80%, 100% { content: '...'; }
}

/* Gradient Text */
.gradient-text {
    background: linear-gradient(45deg, #3B82F6, #8B5CF6, #EC4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Hero Section Enhancements for SMA Negeri Karubaga */
.hero-welcome {
    font-size: 1.2rem;
    font-weight: 300;
    letter-spacing: 0.5px;
}

.hero-title {
    font-size: 4.5rem;
    font-weight: 900;
    line-height: 1.1;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    color: white;
}

.hero-title .text-warning {
    color: #fbbf24 !important;
    text-shadow: 2px 2px 4px rgba(251, 191, 36, 0.3);
}

.hero-badge {
    background: rgba(30, 64, 175, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    font-size: 1rem;
    padding: 15px 30px;
    border-radius: 50px;
    display: inline-block;
}

.hero-building-placeholder {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    min-height: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* Button Enhancements */
.btn-warning.btn-lg {
    background: linear-gradient(45deg, #fbbf24, #f59e0b);
    border: none;
    box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
    transition: all 0.3s ease;
}

.btn-warning.btn-lg:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(251, 191, 36, 0.6);
    background: linear-gradient(45deg, #f59e0b, #d97706);
}

.btn-outline-light.btn-lg {
    border: 2px solid rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.btn-outline-light.btn-lg:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.6);
    transform: translateY(-3px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero-title {
        font-size: 3rem;
    }
    
    .hero-welcome {
        font-size: 1rem;
    }
    
    .hero-badge {
        font-size: 0.9rem;
        padding: 12px 24px;
    }
    
    .hero-building-placeholder {
        min-height: 200px;
    }
    
    .hero-building-placeholder i {
        font-size: 4rem !important;
    }
}

/* Interactive Elements */
.interactive-card {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.interactive-card:hover {
    transform: translateY(-8px) scale(1.02);
}

/* Floating Action Button */
.fab {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #3B82F6, #8B5CF6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
    transition: all 0.3s ease;
    z-index: 1000;
}

.fab:hover {
    transform: scale(1.1);
    box-shadow: 0 15px 40px rgba(59, 130, 246, 0.6);
}

/* Additional responsive for mobile */
@media (max-width: 768px) {
    .fab {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        font-size: 1.2rem;
    }
    
    .scroll-indicator {
        width: 40px;
        height: 40px;
    }
}ent-text {
    background: linear-gradient(45deg, #3B82F6, #8B5CF6, #EC4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Hero Section Enhancements for SMA Negeri Karubaga */
.hero-welcome {
    font-size: 1.2rem;
    font-weight: 300;
    letter-spacing: 0.5px;
}

.hero-title {
    font-size: 4.5rem;
    font-weight: 900;
    line-height: 1.1;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero-title .text-warning {
    color: #fbbf24 !important;
    text-shadow: 2px 2px 4px rgba(251, 191, 36, 0.3);
}

.hero-badge {
    background: rgba(30, 64, 175, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    font-size: 1rem;
    padding: 15px 30px;
    border-radius: 50px;
    display: inline-block;
}

.hero-building-placeholder {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    min-height: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* Button Enhancements */
.btn-warning.btn-lg {
    background: linear-gradient(45deg, #fbbf24, #f59e0b);
    border: none;
    box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
    transition: all 0.3s ease;
}

.btn-warning.btn-lg:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(251, 191, 36, 0.6);
    background: linear-gradient(45deg, #f59e0b, #d97706);
}

.btn-outline-light.btn-lg {
    border: 2px solid rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.btn-outline-light.btn-lg:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.6);
    transform: translateY(-3px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero-title {
        font-size: 3rem;
    }
    
    .hero-welcome {
        font-size: 1rem;
    }
    
    .hero-badge {
        font-size: 0.9rem;
        padding: 12px 24px;
    }
    
    .hero-building-placeholder {
        min-height: 200px;
    }
    
    .hero-building-placeholder i {
        font-size: 4rem !important;
    }
}

/* Interactive Elements */
.interactive-card {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.interactive-card:hover {
    transform: translateY(-8px) scale(1.02);
}

/* Floating Action Button */
.fab {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #3B82F6, #8B5CF6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
    transition: all 0.3s ease;
    z-index: 1000;
}

.fab:hover {
    transform: scale(1.1);
    box-shadow: 0 15px 40px rgba(59, 130, 246, 0.6);
}

/* Additional responsive for mobile */
@media (max-width: 768px) {
    .fab {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        font-size: 1.2rem;
    }
    
    .scroll-indicator {
        width: 40px;
        height: 40px;
    }
}ent-text {
    background: linear-gradient(45deg, #3B82F6, #8B5CF6, #EC4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Interactive Elements */
.interactive-card {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.interactive-card:hover {
    transform: translateY(-8px) scale(1.02);
}

/* Floating Action Button */
.fab {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #3B82F6, #8B5CF6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
    transition: all 0.3s ease;
    z-index: 1000;
}

.fab:hover {
    transform: scale(1.1);
    box-shadow: 0 15px 40px rgba(59, 130, 246, 0.6);
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .hero-btn {
        padding: 12px 30px;
        font-size: 1rem;
    }
    
    .fab {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        font-size: 1.2rem;
    }
    
    .scroll-indicator {
        width: 40px;
        height: 40px;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- ===== HERO SECTION - SMA NEGERI KARUBAGA ===== -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7" data-aos="fade-right" data-aos-delay="200">
                <div class="hero-content">
                    <!-- Welcome Text -->
                    <div class="hero-welcome mb-3" data-aos="fade-up" data-aos-delay="100">
                        <span class="text-white-50 fs-5">Selamat Datang di</span>
                    </div>
                    
                    <!-- School Name -->
                    <h1 class="hero-title mb-4" data-aos="fade-up" data-aos-delay="300">
                        SMA Negeri<br>
                        <span class="text-warning fw-black">Karubaga</span>
                    </h1>
                    
                    <!-- PPDB Badge -->
                    <div class="hero-badge mb-4" data-aos="fade-up" data-aos-delay="400">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Penerimaan Peserta Didik Baru 2024/2025
                    </div>
                    
                    <!-- Description -->
                    <p class="hero-subtitle mb-5" data-aos="fade-up" data-aos-delay="500">
                        Bergabunglah bersama kami untuk mewujudkan masa depan yang cemerlang. 
                        Dapatkan pendidikan berkualitas dengan fasilitas modern dan tenaga pengajar profesional.
                    </p>
                    
                    <!-- Action Buttons -->
                    <div class="hero-buttons d-flex gap-3 flex-wrap" data-aos="fade-up" data-aos-delay="600">
                        <a href="<?php echo e(route('ppdb.form')); ?>" class="btn btn-warning btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg">
                            <i class="fas fa-user-plus me-2"></i>
                            Daftar Sekarang
                        </a>
                        <a href="#informasi-ppdb" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold rounded-pill">
                            <i class="fas fa-info-circle me-2"></i>
                            Informasi PPDB
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- School Building Image -->
            <div class="col-lg-5 text-center" data-aos="fade-left" data-aos-delay="400">
                <div class="hero-image-container position-relative">
                    <!-- You can replace this with actual school building image -->
                    <div class="hero-building-placeholder bg-white bg-opacity-10 rounded-4 p-5 backdrop-blur">
                        <i class="fas fa-school text-warning" style="font-size: 8rem;"></i>
                        <p class="text-white mt-3 mb-0">Gedung SMA Negeri Karubaga</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4" data-aos="fade-up" data-aos-delay="800">
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down text-white"></i>
        </div>
    </div>
</section>

<!-- ===== STATS SECTION ===== -->
<section class="section stats-section" id="statistik">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Statistik Sekolah</h2>
            <p class="section-subtitle">Angka-angka prestasi kami dalam mencetak generasi unggul Indonesia</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo e($jumlahSiswa ?? 150); ?></div>
                    <div class="stat-label">Siswa Aktif</div>
                    <div class="stat-description">Siswa berprestasi dari berbagai daerah</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-number"><?php echo e($jumlahGuru ?? 25); ?></div>
                    <div class="stat-label">Guru Profesional</div>
                    <div class="stat-description">Tenaga pengajar bersertifikat dan berpengalaman</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-number"><?php echo e($jumlahKelas ?? 9); ?></div>
                    <div class="stat-label">Ruang Kelas</div>
                    <div class="stat-description">Ruang belajar modern dengan fasilitas lengkap</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-number"><?php echo e($prestasiCount ?? 15); ?></div>
                    <div class="stat-label">Prestasi</div>
                    <div class="stat-description">Penghargaan akademik dan non-akademik</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== NEWS SECTION ===== -->
<section class="section" id="berita">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Berita & Pengumuman</h2>
            <p class="section-subtitle">Informasi terkini seputar kegiatan dan pencapaian sekolah</p>
        </div>
        
        <div class="row g-4">
            <?php if(isset($pengumumans) && $pengumumans->count() > 0): ?>
                <?php $__currentLoopData = $pengumumans->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pengumuman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
                    <div class="news-card">
                        <div class="news-image">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="news-content">
                            <div class="news-badge"><?php echo e($pengumuman->kategori ?? 'Pengumuman'); ?></div>
                            <h3 class="news-title"><?php echo e(Str::limit($pengumuman->judul, 60)); ?></h3>
                            <p class="news-excerpt"><?php echo e(Str::limit($pengumuman->isi, 120)); ?></p>
                            <div class="news-meta">
                                <a href="<?php echo e(route('berita.detail', $pengumuman->id)); ?>" class="btn btn-read-more">
                                    <i class="fas fa-arrow-right me-1"></i> Baca Selengkapnya
                                </a>
                                <small><?php echo e($pengumuman->created_at->format('d M Y')); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <div class="col-12" data-aos="fade-up">
                    <div class="text-center py-5">
                        <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum ada berita terbaru</h4>
                        <p class="text-muted">Pantau terus untuk mendapatkan informasi terkini</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
            <a href="<?php echo e(route('berita')); ?>" class="btn btn-cta-primary">
                <i class="fas fa-list me-2"></i>
                Lihat Semua Berita
            </a>
        </div>
    </div>
</section>

<!-- ===== FACILITIES SECTION ===== -->
<section class="section facilities-section" id="fasilitas">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Fasilitas Sekolah</h2>
            <p class="section-subtitle">Fasilitas modern dan lengkap untuk mendukung proses pembelajaran</p>
        </div>
        
        <div class="row g-4">
            <?php if(isset($fasilitas) && $fasilitas->count() > 0): ?>
                <?php $__currentLoopData = $fasilitas->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-<?php echo e($facility->icon ?? 'building'); ?>"></i>
                        </div>
                        <h3 class="facility-title"><?php echo e($facility->nama); ?></h3>
                        <p class="facility-description"><?php echo e($facility->deskripsi); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <!-- Default Facilities -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <h3 class="facility-title">Ruang Kelas</h3>
                        <p class="facility-description">Ruang kelas ber-AC dengan fasilitas multimedia dan proyektor untuk pembelajaran interaktif</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <h3 class="facility-title">Lab Komputer</h3>
                        <p class="facility-description">Laboratorium komputer dengan perangkat terbaru dan koneksi internet cepat</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3 class="facility-title">Perpustakaan</h3>
                        <p class="facility-description">Perpustakaan dengan koleksi buku lengkap dan ruang baca yang nyaman</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-flask"></i>
                        </div>
                        <h3 class="facility-title">Lab IPA</h3>
                        <p class="facility-description">Laboratorium IPA dengan peralatan praktikum lengkap untuk eksperimen</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-running"></i>
                        </div>
                        <h3 class="facility-title">Lapangan Olahraga</h3>
                        <p class="facility-description">Lapangan olahraga multifungsi untuk berbagai aktivitas fisik dan ekstrakurikuler</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h3 class="facility-title">Kantin</h3>
                        <p class="facility-description">Kantin sehat dengan menu bergizi dan lingkungan yang bersih</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== TEACHERS SECTION ===== -->
<?php if(isset($gurus) && $gurus->count() > 0): ?>
<section class="section" id="guru">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Tim Pengajar</h2>
            <p class="section-subtitle">Guru-guru profesional dan berpengalaman yang siap membimbing siswa</p>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $gurus->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
                <div class="teacher-card">
                    <div class="teacher-image">
                        <?php if($guru->foto): ?>
                            <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" alt="<?php echo e($guru->nama); ?>" class="w-100 h-100 object-fit-cover">
                        <?php else: ?>
                            <i class="fas fa-user-tie"></i>
                        <?php endif; ?>
                    </div>
                    <div class="teacher-content">
                        <h3 class="teacher-name"><?php echo e($guru->nama); ?></h3>
                        <div class="teacher-subject"><?php echo e($guru->mapel); ?></div>
                        <p class="teacher-bio">Guru profesional dengan pengalaman mengajar yang luas dan dedikasi tinggi</p>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
            <a href="<?php echo e(route('profil')); ?>" class="btn btn-cta-primary">
                <i class="fas fa-users me-2"></i>
                Lihat Semua Guru
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== GALLERY SECTION ===== -->
<?php if(isset($galeris) && $galeris->count() > 0): ?>
<section class="section gallery-section" id="galeri">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Galeri Aktivitas</h2>
            <p class="section-subtitle">Dokumentasi kegiatan dan pencapaian siswa SMPN_GOYAGE</p>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $galeris->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $galeri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
                <div class="gallery-item">
                    <?php if($galeri->file_path): ?>
                        <img src="<?php echo e(asset('storage/' . $galeri->file_path)); ?>" alt="<?php echo e($galeri->keterangan); ?>" class="w-100 h-100 object-fit-cover">
                    <?php else: ?>
                        <i class="fas fa-image"></i>
                    <?php endif; ?>
                    <div class="gallery-overlay">
                        <h4><?php echo e($galeri->keterangan); ?></h4>
                        <p><?php echo e($galeri->kategori); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
            <a href="<?php echo e(route('galeri')); ?>" class="btn btn-cta-primary">
                <i class="fas fa-images me-2"></i>
                Lihat Galeri Lengkap
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== CTA SECTION ===== -->
<section class="section cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <h2 class="cta-title">
                    <i class="fas fa-rocket me-3"></i>
                    Bergabunglah dengan Kami!
                </h2>
                <p class="cta-subtitle">
                    PPDB Online 2025/2026 telah dibuka. Daftar sekarang dan raih masa depan gemilang bersama SMPN_GOYAGE
                </p>
                <div class="cta-buttons">
                    <a href="<?php echo e(route('ppdb.form')); ?>" class="btn btn-cta-primary">
                        <i class="fas fa-user-plus me-2"></i>
                        Daftar PPDB 2025
                    </a>
                    <a href="<?php echo e(route('profil')); ?>" class="btn btn-cta-secondary">
                        <i class="fas fa-info-circle me-2"></i>
                        Tentang Sekolah
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PENGUMUMAN SECTION -->
<section class="py-5 bg-light" data-aos="fade-up">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="section-title mb-4">
                    <i class="fas fa-bullhorn me-3"></i>
                    Pengumuman Terbaru
                </h2>
                <p class="section-subtitle">Informasi penting dan terkini dari sekolah</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php if(isset($pengumumans) && $pengumumans->count()): ?>
                <?php $__currentLoopData = $pengumumans->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pengumuman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
                    <div class="pengumuman-card h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="pengumuman-badge">
                                    <i class="fas fa-megaphone me-1"></i>
                                    <?php echo e($pengumuman->kategori ?? 'Pengumuman'); ?>

                                </span>
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i>
                                    <?php echo e($pengumuman->created_at->diffForHumans()); ?>

                                </small>
                            </div>
                            <h5 class="card-title fw-bold mb-3"><?php echo e($pengumuman->judul); ?></h5>
                            <p class="card-text text-muted small mb-4"><?php echo e(Str::limit($pengumuman->isi, 80)); ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="<?php echo e(route('berita.detail', $pengumuman->id)); ?>" class="btn btn-primary btn-sm px-4 rounded-pill">
                                        <i class="fas fa-book-open me-1"></i> Baca
                                    </a>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        <?php echo e($pengumuman->created_at->format('d M Y')); ?>

                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php else: ?>
                <div class="text-center py-8" data-aos="fade-up">
                    <div class="empty-state">
                        <i class="fas fa-newspaper fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted mb-2">Belum ada pengumuman</h4>
                        <p class="text-muted">Cek lagi nanti ya!</p>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="200">
                    <a href="<?php echo e(route('berita')); ?>" class="btn btn-primary btn-lg px-6 py-3 fw-bold rounded-pill">
                        <i class="fas fa-list me-2"></i>
                        Lihat Semua Pengumuman
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FASILITAS & LAYANAN ENHANCED -->
<section class="py-5 bg-gradient-to-r from-blue-50 to-indigo-50" data-aos="fade-up">
    <div class="container">
        <div class="row mb-5">
            <!-- Fasilitas -->
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="text-center mb-5" data-aos="fade-right">
                    <h3 class="h2 fw-bold mb-2 text-primary">
                        <i class="fas fa-building me-2"></i>Fasilitas Sekolah
                    </h3>
                    <p class="lead text-muted">Fasilitas modern & lengkap untuk pembelajaran terbaik</p>
                </div>
                <div class="row g-4">
                    <?php if(isset($fasilitas) && $fasilitas->count()): ?>
                        <?php $__currentLoopData = $fasilitas->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $fasilitas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="<?php echo e($index * 100); ?>">
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon">
                                    <i class="fas fa-<?php echo e($fasilitas->icon ?? 'building'); ?>"></i>
                                </div>
                                <h6 class="fw-bold mb-2"><?php echo e($fasilitas->nama); ?></h6>
                                <p class="text-muted small"><?php echo e(Str::limit($fasilitas->deskripsi, 60)); ?></p>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <!-- Fallback fasilitas -->
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon">
                                    <i class="fas fa-school"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Ruang Kelas</h6>
                                <p class="text-muted small">Kelas AC nyaman dengan fasilitas lengkap</p>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon">
                                    <i class="fas fa-laptop"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Lab Komputer</h6>
                                <p class="text-muted small">Komputer modern dengan internet cepat</p>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Perpustakaan</h6>
                                <p class="text-muted small">Koleksi buku lengkap & ruang baca</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Layanan -->
            <div class="col-lg-6">
                <div class="text-center mb-5" data-aos="fade-left">
                    <h3 class="h2 fw-bold mb-2 text-success">
                        <i class="fas fa-hand-holding-heart me-2"></i>Layanan Siswa
                    </h3>
                    <p class="lead text-muted">Layanan pendukung pembelajaran & ekstrakurikuler</p>
                </div>
                <div class="row g-4">
                    <?php if(isset($layanans) && $layanans->count()): ?>
                        <?php $__currentLoopData = $layanans->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="<?php echo e(($index + 3) * 100); ?>">
                            <div class="fasilitas-card">
                                <?php if($layanan->gambar): ?>
                                <img src="<?php echo e(asset('layanan_images/' . $layanan->gambar)); ?>" class="card-img-top rounded-top" style="height: 140px; object-fit: cover;" alt="<?php echo e($layanan->nama_layanan); ?>">
                                <?php else: ?>
                                <div class="fasilitas-icon mb-3">
                                    <i class="fas fa-star"></i>
                                </div>
                                <?php endif; ?>
                                <div class="card-body p-3 text-center">
                                    <h6 class="fw-bold mb-2"><?php echo e($layanan->nama_layanan); ?></h6>
                                    <p class="text-muted small mb-3"><?php echo e(Str::limit($layanan->deskripsi, 50)); ?></p>
                                    <?php if($layanan->link): ?>
                                    <a href="<?php echo e($layanan->link); ?>" class="btn btn-sm btn-success rounded-pill">
                                        <i class="fas fa-external-link-alt me-1"></i>Buka
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <!-- Fallback layanan -->
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon">
                                    <i class="fas fa-bus"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Antar Jemput</h6>
                                <p class="text-muted small">Layanan transportasi sekolah</p>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="500">
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Kantin</h6>
                                <p class="text-muted small">Makanan sehat & bergizi</p>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <h6 class="fw-bold mb-2">UKS</h6>
                                <p class="text-muted small">Unit kesehatan sekolah</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GALERI PHOTO FEED ENHANCED -->
<?php if(isset($galeris) && $galeris->count()): ?>
<section class="py-5" data-aos="fade-up">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-4 fw-bold mb-3">
                <i class="fas fa-camera-retro me-2"></i>Galeri Aktivitas
            </h2>
            <p class="lead text-muted">Momen-momen terbaik siswa SMPN_GOYAGE</p>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = $galeris->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $galeri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="<?php echo e($index * 50); ?>">
                <div class="galeri-item">
                    <img src="<?php echo e(asset('storage/' . $galeri->file_path)); ?>" class="card-img-top" style="height: 250px; object-fit: cover;" alt="<?php echo e($galeri->keterangan); ?>" loading="lazy">
                    <div class="galeri-overlay">
                        <h6 class="fw-bold mb-1"><?php echo e(Str::limit($galeri->keterangan, 25)); ?></h6>
                        <small class="badge bg-light text-dark">
                            <i class="fas fa-folder me-1"></i><?php echo e($galeri->kategori); ?>

                        </small>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
            <a href="<?php echo e(route('galeri')); ?>" class="btn btn-primary btn-lg px-6 py-3 fw-bold shadow-lg rounded-pill">
                <i class="fas fa-images me-2"></i>
                Lihat Galeri Lengkap (<?php echo e($galeris->count()); ?> Foto)
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- GURU TEAM GRID ENHANCED -->
<?php if(isset($gurus) && $gurus->count()): ?>
<section class="py-5 bg-light" data-aos="fade-up">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-4 fw-bold mb-3">
                <i class="fas fa-chalkboard-teacher me-2"></i>Tim Pengajar
            </h2>
            <p class="lead text-muted"><?php echo e($gurus->count()); ?> Guru Profesional & Berpengalaman</p>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = $gurus->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="<?php echo e($index * 100); ?>">
                <div class="card border-0 shadow h-100 text-center rounded-4 overflow-hidden teacher-card">
                    <div class="position-relative">
                        <img src="<?php echo e($guru->foto ? asset('storage/' . $guru->foto) : asset('images/logo.jpg')); ?>" class="card-img-top" style="height: 280px; object-fit: cover;" alt="<?php echo e($guru->nama); ?>">
                        <div class="position-absolute top-3 end-3">
                            <span class="badge bg-primary px-3 py-2 fw-semibold rounded-pill">
                                <i class="fas fa-graduation-cap me-1"></i>Guru
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-2"><?php echo e($guru->nama); ?></h5>
                        <p class="text-primary fw-semibold mb-0"><?php echo e($guru->mapel); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CALL TO ACTION FINAL ENHANCED -->
<section class="cta-section py-5 text-white text-center" data-aos="fade-up">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="display-3 fw-bold mb-4">
                    <i class="fas fa-rocket me-3"></i>Bergabunglah dengan Kami!
                </h2>
                <p class="lead fs-4 mb-5">PPDB Online 2025/2026 - Daftar sekarang dan dapatkan pendidikan terbaik untuk masa depan anak Anda</p>
                <div class="d-grid d-md-flex gap-3 justify-content-center">
                    <a href="<?php echo e(route('ppdb.form')); ?>" class="btn btn-warning btn-xl px-8 py-4 fw-bold fs-4 shadow-2xl mb-3 mb-md-0 hero-btn">
                        <i class="fas fa-user-plus me-3"></i>
                        DAFTAR PPDB 2025
                    </a>
                    <a href="<?php echo e(route('profil')); ?>" class="btn btn-light btn-xl px-8 py-4 fw-bold fs-4 hero-btn">
                        <i class="fas fa-info-circle me-3"></i>
                        Tentang Sekolah
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Floating Action Button -->
<a href="<?php echo e(route('ppdb.form')); ?>" class="fab text-decoration-none" title="Daftar PPDB 2025">
    <i class="fas fa-plus"></i>
</a>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling untuk anchor links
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

    // Counter animation untuk statistik
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 100;
        const timer = setInterval(() => {
            current += increment;
            element.textContent = Math.floor(current);
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            }
        }, 20);
    }

    // Trigger counter animation saat scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target.querySelector('.stat-number');
                if (counter && !counter.classList.contains('animated')) {
                    counter.classList.add('animated');
                    const target = parseInt(counter.textContent);
                    counter.textContent = '0';
                    animateCounter(counter, target);
                }
            }
        });
    });

    document.querySelectorAll('.stat-card').forEach(card => {
        observer.observe(card);
    });

    // Parallax effect untuk hero section
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelector('.hero-section');
        if (parallax) {
            const speed = scrolled * 0.2;
            parallax.style.transform = `translateY(${speed}px)`;
        }
    });

    // Hover effect untuk cards
    document.querySelectorAll('.stat-card, .pengumuman-card, .teacher-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Loading animation untuk gambar
    document.querySelectorAll('img').forEach(img => {
        img.style.opacity = '0';
        img.style.transform = 'scale(0.8)';
        img.style.transition = 'all 0.5s ease';
        
        img.addEventListener('load', function() {
            this.style.opacity = '1';
            this.style.transform = 'scale(1)';
        });
    });
});

// Preloader
window.addEventListener('load', function() {
    const preloader = document.createElement('div');
    preloader.className = 'preloader';
    preloader.innerHTML = `
        <div class="preloader-content">
            <div class="spinner-border text-light" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-white fw-bold">Memuat SMPN_GOYAGE...</p>
        </div>
    `;
    
    preloader.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        color: white;
        text-align: center;
        transition: opacity 0.5s ease;
    `;
    
    document.body.appendChild(preloader);
    
    setTimeout(() => {
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.remove();
        }, 500);
    }, 2000);
});
</script>
<?php $__env->stopPush(); ?>


<?php $__env->startPush('scripts'); ?>
<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        mirror: false
    });

    // Counter animation untuk statistik
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 100;
        const timer = setInterval(() => {
            current += increment;
            element.textContent = Math.floor(current);
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            }
        }, 20);
    }

    // Trigger counter animation saat scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target.querySelector('.stat-number');
                if (counter && !counter.classList.contains('animated')) {
                    counter.classList.add('animated');
                    const target = parseInt(counter.textContent);
                    counter.textContent = '0';
                    animateCounter(counter, target);
                }
            }
        });
    });

    document.querySelectorAll('.stat-card').forEach(card => {
        observer.observe(card);
    });

    // Smooth scrolling untuk anchor links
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

    // Parallax effect untuk hero section
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelector('.hero-section');
        if (parallax) {
            const speed = scrolled * 0.3;
            parallax.style.transform = `translateY(${speed}px)`;
        }
    });

    // Loading animation untuk gambar
    document.querySelectorAll('img').forEach(img => {
        img.style.opacity = '0';
        img.style.transform = 'scale(0.8)';
        img.style.transition = 'all 0.5s ease';
        
        img.addEventListener('load', function() {
            this.style.opacity = '1';
            this.style.transform = 'scale(1)';
        });
    });

    // Hover effects untuk cards
    document.querySelectorAll('.stat-card, .news-card, .facility-card, .teacher-card, .gallery-item').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Preloader
    const preloader = document.createElement('div');
    preloader.className = 'preloader';
    preloader.innerHTML = `
        <div class="preloader-content">
            <div class="spinner-border text-warning" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-white fw-bold">Memuat SMPN_GOYAGE...</p>
        </div>
    `;
    
    preloader.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #0f172a, #1e293b, #374151);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        color: white;
        text-align: center;
        transition: opacity 0.5s ease;
    `;
    
    document.body.appendChild(preloader);
    
    setTimeout(() => {
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.remove();
        }, 500);
    }, 2000);

    // Back to top button
    const backToTop = document.createElement('button');
    backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTop.className = 'btn btn-warning position-fixed';
    backToTop.style.cssText = `
        bottom: 100px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: none;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    `;
    
    document.body.appendChild(backToTop);
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    });
    
    backToTop.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/frontend/beranda.blade.php ENDPATH**/ ?>