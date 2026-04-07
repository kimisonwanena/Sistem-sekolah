@extends('layouts.frontend')

@section('title', 'Kontak - SMPN KUTIME')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Hubungi Kami</h1>
                <p class="lead">Silakan hubungi kami untuk informasi lebih lanjut</p>
            </div>
        </div>
    </div>
</div>

<!-- Kontak Section -->
<section class="py-5">
    <div class="container">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- Info Kontak -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-4">
                        <h3 class="mb-4 fw-bold text-primary">Informasi Kontak</h3>
                        
                        <div class="contact-info-item mb-4">
                            <div class="d-flex align-items-start">
                                <div class="icon-box bg-primary-light rounded-3 d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Alamat</h6>
                                    <p class="text-muted mb-0 small">Jl. Petaminan No. 123, Kabupaten Tolikara, Provinsi Papua Pegunungan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-info-item mb-4">
                            <div class="d-flex align-items-start">
                                <div class="icon-box bg-success-light rounded-3 d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-phone text-success"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Telepon/WhatsApp</h6>
                                    <p class="text-muted mb-0 small">082277624798</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-info-item mb-4">
                            <div class="d-flex align-items-start">
                                <div class="icon-box bg-warning-light rounded-3 d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-envelope text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Email</h6>
                                    <p class="text-muted mb-0 small">Kimisosonwanena@gmail.com</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-info-item mb-4">
                            <div class="d-flex align-items-start">
                                <div class="icon-box bg-info-light rounded-3 d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-globe text-info"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Website</h6>
                                    <p class="text-muted mb-0 small">www.smpnGoyage.sch.id</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="fw-bold mb-3">Ikuti Kami</h6>
                        <div class="social-icons">
                            <a href="#" class="facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="youtube" title="YouTube"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Kontak -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-paper-plane text-white fs-5"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0">Kirim Pesan</h3>
                                <p class="text-muted mb-0">Isi formulir di bawah untuk menghubungi kami</p>
                            </div>
                        </div>
                        
                        <form action="{{ route('kontak.post') }}" method="POST" class="contact-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" class="form-control border-start-0 @error('nama') is-invalid @enderror" 
                                               name="nama" placeholder="Masukkan nama lengkap" 
                                               value="{{ old('nama') }}" required>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror" 
                                               name="email" placeholder="email@contoh.com" 
                                               value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">No. Telepon/WhatsApp <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-phone text-muted"></i></span>
                                        <input type="tel" class="form-control border-start-0 @error('telepon') is-invalid @enderror" 
                                               name="telepon" placeholder="0822xxxxx" 
                                               value="{{ old('telepon') }}" required>
                                        @error('telepon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Subjek <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-tag text-muted"></i></span>
                                        <select class="form-select border-start-0 @error('subjek') is-invalid @enderror" name="subjek" required>
                                            <option value="">Pilih subjek...</option>
                                            <option value="Informasi PPDB" {{ old('subjek') == 'Informasi PPDB' ? 'selected' : '' }}>Informasi PPDB</option>
                                            <option value="Informasi Akademik" {{ old('subjek') == 'Informasi Akademik' ? 'selected' : '' }}>Informasi Akademik</option>
                                            <option value="Keluhan / Saran" {{ old('subjek') == 'Keluhan / Saran' ? 'selected' : '' }}>Keluhan / Saran</option>
                                            <option value="Kerja Sama" {{ old('subjek') == 'Kerja Sama' ? 'selected' : '' }}>Kerja Sama</option>
                                            <option value="Lainnya" {{ old('subjek') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                        @error('subjek')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <label class="form-label fw-semibold">Pesan <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('pesan') is-invalid @enderror" 
                                          name="pesan" rows="5" 
                                          placeholder="Tulis pesan Anda di sini..." required>{{ old('pesan') }}</textarea>
                                @error('pesan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Peta Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold">Lokasi Kami</h2>
            <p class="text-muted">Temukan kami di peta</p>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-0">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.0!2d106.8!3d-6.2!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTInMDAuMCJTIDEwNsKwNDgnMDAuMCJF!5e0!3m2!1sid!2sid!4v1234567890"
                            width="100%" 
                            height="450" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Contact Info Styles */
.contact-info-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.contact-info-item:hover {
    background: #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.icon-box {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
}

.bg-primary-light { background: rgba(13, 110, 253, 0.1); }
.bg-success-light { background: rgba(25, 135, 84, 0.1); }
.bg-warning-light { background: rgba(255, 193, 7, 0.1); }
.bg-info-light { background: rgba(13, 202, 240, 0.1); }

/* Social Icons */
.social-icons {
    display: flex;
    gap: 12px;
}

.social-icons a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    transition: all 0.3s ease;
    text-decoration: none;
}

.social-icons a.facebook { background: #1877f2; color: white; }
.social-icons a.instagram { 
    background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); 
    color: white; 
}
.social-icons a.youtube { background: #ff0000; color: white; }
.social-icons a.twitter { background: #1da1f2; color: white; }

.social-icons a:hover {
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    color: white;
}

/* Form Styles */
.contact-form .input-group-text {
    padding: 0.75rem 1rem;
}

.contact-form .form-control,
.contact-form .form-select {
    padding: 0.75rem 1rem;
    border-color: #dee2e6;
    transition: all 0.3s ease;
}

.contact-form .form-control:focus,
.contact-form .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}

.contact-form .input-group-text:focus-within {
    border-color: #0d6efd;
}

/* Button Styles */
.btn-primary {
    padding: 12px 30px;
    font-size: 1rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0a58ca 0%, #084298 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
}

/* Alert Animation */
.alert {
    border-radius: 10px;
    border: none;
}

.alert-success {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.alert-danger {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

/* Card Shadow */
.card {
    border-radius: 15px;
    overflow: hidden;
}

/* Section Title */
.section-title {
    position: relative;
    display: inline-block;
    padding-bottom: 10px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #0d6efd, #0a58ca);
    border-radius: 2px;
}

/* Responsive */
@media (max-width: 768px) {
    .contact-form .row {
        margin: 0;
    }
    
    .contact-form .col-md-6 {
        padding: 0;
    }
}
</style>
@endsection

