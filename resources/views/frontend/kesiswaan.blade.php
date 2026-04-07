@extends('layouts.frontend')

@section('title', 'Kesiswaan - SMPN KUTIME')

@section('content')

{{-- Page Header --}}
<section class="page-header" style="
    background: linear-gradient(rgba(37, 99, 235, 0.9), rgba(29, 78, 216, 0.9)),
    url('{{ asset('images/Pendidikan.webp') }}') no-repeat center center;
    background-size: cover;
    padding: 100px 0 60px;
">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 10px;">Kesiswaan</h1>
                <p style="font-size: 1.1rem; opacity: 0.9;">Informasi lengkap tentang organisasi siswa di SMPN KUTIME</p>
            </div>
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section style="padding: 60px 0; background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div style="text-align: center; padding: 30px 20px;">
                    <div style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; border: 2px solid #fbbf24;">
                        <i class="fas fa-users" style="font-size: 2rem; color: #fbbf24;"></i>
                    </div>
                    <div style="font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 5px;">{{ $jumlahSiswa }}</div>
                    <div style="color: rgba(255, 255, 255, 0.8); font-size: 1rem; font-weight: 500;">Total Siswa</div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="text-align: center; padding: 30px 20px;">
                    <div style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; border: 2px solid #fbbf24;">
                        <i class="fas fa-user-tie" style="font-size: 2rem; color: #fbbf24;"></i>
                    </div>
                    <div style="font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 5px;">{{ $osis->count() }}</div>
                    <div style="color: rgba(255, 255, 255, 0.8); font-size: 1rem; font-weight: 500;">Anggota OSIS</div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="text-align: center; padding: 30px 20px;">
                    <div style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; border: 2px solid #fbbf24;">
                        <i class="fas fa-balance-scale" style="font-size: 2rem; color: #fbbf24;"></i>
                    </div>
                    <div style="font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 5px;">{{ $mpk->count() }}</div>
                    <div style="color: rgba(255, 255, 255, 0.8); font-size: 1rem; font-weight: 500;">Anggota MPK</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Menu Kesiswaan --}}
<section style="padding: 80px 0; background: #f8fafc;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 2.2rem; font-weight: 800; color: #1e293b; margin-bottom: 10px;">Layanan Kesiswaan</h2>
            <div style="width: 60px; height: 4px; background: #2563eb; margin: 0 auto 15px;"></div>
            <p style="color: #64748b; font-size: 1rem;">Pilih layanan kesiswaan yang ingin Anda lihat</p>
        </div>

        <div class="row">
            {{-- OSIS Card --}}
            <div class="col-md-6 mb-4">
                <div class="card h-100" style="border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden;">
                    <div style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); padding: 40px; text-align: center;">
                        <i class="fas fa-user-tie" style="font-size: 4rem; color: white;"></i>
                        <h3 style="color: white; font-weight: 700; margin-top: 20px; margin-bottom: 10px;">OSIS</h3>
                        <p style="color: rgba(255,255,255,0.9); margin-bottom: 0;">Organisasi Siswa Intra Sekolah</p>
                    </div>
                    <div class="card-body" style="padding: 30px;">
                        <p style="color: #64748b; margin-bottom: 20px;">Wadah organisasi siswa yang bertujuan mengembangkan kepemimpinan, kreativitas, dan karakter siswa melalui berbagai program kerja dan kegiatan.</p>
                        <ul style="list-style: none; padding: 0; margin-bottom: 0;">
                            <li style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                <i class="fas fa-check-circle text-primary me-2"></i>Pengembangan Kepemimpinan
                            </li>
                            <li style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                <i class="fas fa-check-circle text-primary me-2"></i>Program Kerja Kreatif
                            </li>
                            <li style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                <i class="fas fa-check-circle text-primary me-2"></i>Pengembangan Karakter
                            </li>
                            <li style="padding: 8px 0;">
                                <i class="fas fa-check-circle text-primary me-2"></i>Ekstrakurikuler
                            </li>
                        </ul>
                        <a href="{{ route('osis') }}" class="btn w-100 mt-3" style="background: #2563eb; color: white; font-weight: 600; border-radius: 8px;">
                            <i class="fas fa-arrow-right me-2"></i>Lihat Selengkapnya
                        </a>
                    </div>
                </div>
            </div>

            {{-- MPK Card --}}
            <div class="col-md-6 mb-4">
                <div class="card h-100" style="border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden;">
                    <div style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 40px; text-align: center;">
                        <i class="fas fa-balance-scale" style="font-size: 4rem; color: white;"></i>
                        <h3 style="color: white; font-weight: 700; margin-top: 20px; margin-bottom: 10px;">MPK</h3>
                        <p style="color: rgba(255,255,255,0.9); margin-bottom: 0;">Majelis Permusyawaratan Kelas</p>
                    </div>
                    <div class="card-body" style="padding: 30px;">
                        <p style="color: #64748b; margin-bottom: 20px;">Lembaga legislatif siswa yang berfungsi sebagai badan pengawas jalannya kegiatan OSIS dan menyalurkan aspirasi siswa kepada sekolah.</p>
                        <ul style="list-style: none; padding: 0; margin-bottom: 0;">
                            <li style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                <i class="fas fa-check-circle text-success me-2"></i>Mengawasi Kinerja OSIS
                            </li>
                            <li style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                <i class="fas fa-check-circle text-success me-2"></i>Menampung Aspirasi
                            </li>
                            <li style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                <i class="fas fa-check-circle text-success me-2"></i>Mediator Siswa-Sekolah
                            </li>
                            <li style="padding: 8px 0;">
                                <i class="fas fa-check-circle text-success me-2"></i>Mengevaluasi Program
                            </li>
                        </ul>
                        <a href="{{ route('osis') }}" class="btn w-100 mt-3" style="background: #059669; color: white; font-weight: 600; border-radius: 8px;">
                            <i class="fas fa-arrow-right me-2"></i>Lihat Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Informasi Tambahan --}}
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 20px;">Tentang Kesiswaan</h3>
                <p style="color: #64748b; line-height: 1.8; margin-bottom: 20px;">
                    Kesiswaan adalah bagian dari sekolah yang mengelola kegiatan ekstrakurikuler dan organisasi siswa. 
                    Di SMPN KUTIME, kami memiliki dua organisasi siswa utama yaitu OSIS dan MPK yang bekerja sama 
                    untuk mengembangkan potensi siswa secara optimal.
                </p>
                <p style="color: #64748b; line-height: 1.8;">
                    Melalui kedua organisasi ini, siswa dapat mengembangkan kemampuan kepemimpinan, kreatifitas, 
                    dan karakter mereka melalui berbagai program kerja yang diselenggarakan sepanjang tahun ajaran.
                </p>
            </div>
            <div class="col-md-6">
                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 20px;">Contact Kesiswaan</h3>
                <div style="background: #f8fafc; border-radius: 12px; padding: 30px;">
                    <div style="margin-bottom: 20px;">
                        <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 10px;">
                            <i class="fas fa-user text-primary me-2"></i>Pembimbing OSIS
                        </h6>
                        <p style="color: #64748b; margin-bottom: 0;">Hubungi untuk informasi OSIS</p>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 10px;">
                            <i class="fas fa-envelope text-primary me-2"></i>Email
                        </h6>
                        <p style="color: #64748b; margin-bottom: 0;">kesiswaan@smpnkutime.sch.id</p>
                    </div>
                    <div>
                        <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 10px;">
                            <i class="fas fa-phone text-primary me-2"></i>Telepon
                        </h6>
                        <p style="color: #64748b; margin-bottom: 0;">(021) 123-4567</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
