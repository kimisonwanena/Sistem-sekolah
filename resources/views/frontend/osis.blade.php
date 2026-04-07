@extends('layouts.frontend')

@section('title', 'OSIS & MPK - SMPN KUTIME')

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
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 10px;">OSIS & MPK</h1>
                <p style="font-size: 1.1rem; opacity: 0.9;">Organisasi Siswa Intra Sekolah & Majelis Permusyawaratan Kelas</p>
            </div>
        </div>
    </div>
</section>

{{-- OSIS Section --}}
<section style="padding: 80px 0; background: #f8fafc;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 2.2rem; font-weight: 800; color: #1e293b; margin-bottom: 10px;">Organisasi Siswa Intra Sekolah (OSIS)</h2>
            <div style="width: 60px; height: 4px; background: #2563eb; margin: 0 auto 15px;"></div>
            <p style="color: #64748b; font-size: 1rem;">Wadah organisasi siswa yang bertujuan mengembangkan kepemimpinan, kreativitas, dan karakter siswa</p>
        </div>

        {{-- Pengurus Inti --}}
        <div class="mb-5">
            <h4 style="color: #1e293b; margin-bottom: 30px; text-align: center;"><i class="fas fa-star text-warning me-2"></i>Pengurus Inti</h4>
            <div class="row justify-content-center">
                @if($pengurusInti->count() > 0)
                    @foreach($pengurusInti as $item)
                        <div class="col-md-3 col-sm-6 mb-4">
                            <div class="card h-100 text-center" style="border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden;">
                                <div style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); padding: 20px;">
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 4px solid white;">
                                    @else
                                        <img src="{{ asset('images/123.jpg') }}" alt="Default" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 4px solid white;">
                                    @endif
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    <h5 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 5px;">{{ $item->nama }}</h5>
                                    <p style="color: #2563eb; font-weight: 600; font-size: 0.9rem; margin-bottom: 5px;">{{ $item->jabatan }}</p>
                                    <p style="color: #64748b; font-size: 0.85rem;">Kelas {{ $item->kelas }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada data pengurus inti</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Seksi --}}
        @if($seksi->count() > 0)
        <div class="mb-5">
            <h4 style="color: #1e293b; margin-bottom: 30px; text-align: center;"><i class="fas fa-users text-success me-2"></i>Seksi-Seksi</h4>
            <div class="row">
                @foreach($seksi as $item)
                    <div class="col-md-2 col-sm-4 mb-3">
                        <div class="card h-100 text-center" style="border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                            <div class="card-body" style="padding: 15px;">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%; margin-bottom: 10px;">
                                @else
                                    <img src="{{ asset('images/123.jpg') }}" alt="Default" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%; margin-bottom: 10px;">
                                @endif
                                <h6 style="font-size: 0.9rem; font-weight: 700; color: #1e293b; margin-bottom: 3px;">{{ $item->nama }}</h6>
                                <p style="color: #059669; font-size: 0.75rem; font-weight: 600; margin-bottom: 0;">{{ $item->nama_jabatan ?? $item->jabatan }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Program Kerja --}}
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <h4 style="color: #1e293b; margin-bottom: 25px; text-align: center;"><i class="fas fa-tasks text-primary me-2"></i>Program Kerja OSIS</h4>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div style="padding: 15px; background: #f8fafc; border-radius: 8px; height: 100%;">
                        <h6 style="color: #2563eb; font-weight: 700; margin-bottom: 10px;"><i class="fas fa-school me-2"></i>MPLS</h6>
                        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Masa Pengenalan Lingkungan Sekolah</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div style="padding: 15px; background: #f8fafc; border-radius: 8px; height: 100%;">
                        <h6 style="color: #2563eb; font-weight: 700; margin-bottom: 10px;"><i class="fas fa-futbol me-2"></i>Class Meeting</h6>
                        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Pertemuan kelas dan kompetisi sehat</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div style="padding: 15px; background: #f8fafc; border-radius: 8px; height: 100%;">
                        <h6 style="color: #2563eb; font-weight: 700; margin-bottom: 10px;"><i class="fas fa-flag me-2"></i>Peringatan Hari Besar</h6>
                        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Perayaan hari besar nasional</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div style="padding: 15px; background: #f8fafc; border-radius: 8px; height: 100%;">
                        <h6 style="color: #2563eb; font-weight: 700; margin-bottom: 10px;"><i class="fas fa-hand-holding-heart me-2"></i>Bakti Sosial</h6>
                        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Program pengabdian masyarakat</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div style="padding: 15px; background: #f8fafc; border-radius: 8px; height: 100%;">
                        <h6 style="color: #2563eb; font-weight: 700; margin-bottom: 10px;"><i class="fas fa-palette me-2"></i>Pentas Seni</h6>
                        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Pameran karya siswa</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div style="padding: 15px; background: #f8fafc; border-radius: 8px; height: 100%;">
                        <h6 style="color: #2563eb; font-weight: 700; margin-bottom: 10px;"><i class="fas fa-balance-scale me-2"></i>PPK</h6>
                        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Program Penguatan karakter</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MPK Section --}}
<section style="padding: 80px 0; background: linear-gradient(135deg, #059669 0%, #047857 100%);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 2.2rem; font-weight: 800; color: white; margin-bottom: 10px;">Majelis Permusyawaratan Kelas (MPK)</h2>
            <div style="width: 60px; height: 4px; background: #fbbf24; margin: 0 auto 15px;"></div>
            <p style="color: rgba(255, 255, 255, 0.9); font-size: 1rem;">Lembaga legislatif siswa yang berfungsi sebagai badan pengawas jalannya kegiatan OSIS</p>
        </div>

        {{-- Struktur MPK --}}
        <div class="row justify-content-center">
            @if($mpk->count() > 0)
                @foreach($mpk as $item)
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card h-100 text-center" style="border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); overflow: hidden;">
                            <div style="background: white; padding: 20px;">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 4px solid #059669;">
                                @else
                                    <img src="{{ asset('images/123.jpg') }}" alt="Default" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 4px solid #059669;">
                                @endif
                            </div>
                            <div class="card-body" style="padding: 20px; background: #f8fafc;">
                                <h5 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 5px;">{{ $item->nama }}</h5>
                                <p style="color: #059669; font-weight: 600; font-size: 0.9rem; margin-bottom: 5px;">{{ $item->jabatan }}</p>
                                <p style="color: #64748b; font-size: 0.85rem;">Kelas {{ $item->kelas }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center">
                    <p class="text-white">Belum ada data MPK</p>
                </div>
            @endif
        </div>

        {{-- Tugas & Fungsi MPK --}}
        <div style="background: white; border-radius: 12px; padding: 30px; margin-top: 40px;">
            <h4 style="color: #1e293b; margin-bottom: 25px; text-align: center;"><i class="fas fa-clipboard-list text-success me-2"></i>Tugas & Fungsi MPK</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div style="display: flex; align-items: start; gap: 15px;">
                        <div style="width: 40px; height: 40px; background: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                        <div>
                            <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 5px;">Mengawasi Kinerja OSIS</h6>
                            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Memastikan program kerja OSIS berjalan dengan baik</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div style="display: flex; align-items: start; gap: 15px;">
                        <div style="width: 40px; height: 40px; background: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-comments text-white"></i>
                        </div>
                        <div>
                            <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 5px;">Menampung Aspirasi Siswa</h6>
                            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Menerima dan menyalurkan aspirasi siswa kepada sekolah</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div style="display: flex; align-items: start; gap: 15px;">
                        <div style="width: 40px; height: 40px; background: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-handshake text-white"></i>
                        </div>
                        <div>
                            <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 5px;">Mediator Siswa & Sekolah</h6>
                            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Menjadi桥梁 antara siswa dan pihak sekolah</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div style="display: flex; align-items: start; gap: 15px;">
                        <div style="width: 40px; height: 40px; background: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        <div>
                            <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 5px">Mengevaluasi Program OSIS</h6>
                            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0;">Melakukan evaluasi terhadap program kerja OSIS</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section style="padding: 60px 0; background: #f1f5f9;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 10px;">Ingin bergabung dengan OSIS atau MPK?</h3>
                <p style="color: #64748b; margin-bottom: 0;">Hubungi bagian kesiswaan untuk informasi lebih lanjut</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('kontak') }}" class="btn btn-lg" style="background: #2563eb; color: white; font-weight: 600; border-radius: 8px;">
                    <i class="fas fa-phone-alt me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
