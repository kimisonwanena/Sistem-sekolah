@extends('layouts.siswa')

@section('title', 'Rapot Siswa - Laporan Nilai Lengkap')

@section('content')
<!-- Rapot Print-Friendly Styles -->
<style>
.rapot-container { max-width: 1200px; margin: 0 auto; }
.rapot-hero { 
    background: linear-gradient(135deg, #1e3a8a, #3b82f6, #1e40af); 
    color: white; 
    padding: 3rem 2rem; 
    border-radius: 20px; 
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(30, 58, 138, 0.3);
}
@media print {
    .no-print { display: none !important; }
    .rapot-hero { background: #1e40af !important; color: white; }
    .btn { display: none; }
    body { font-size: 11pt; }
}
.rapot-stats { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 2rem; margin-bottom: 2rem; }
.mapel-card { 
    border: none; border-radius: 16px; overflow: hidden; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 1.5rem;
}
.final-grade { font-size: 2.5rem; font-weight: bold; }
.grade-a { color: #10b981; }
.grade-b { color: #f59e0b; }
.grade-c { color: #f97316; }
.grade-d { color: #ef4444; }
</style>

<div class="rapot-container">
    <!-- Rapot Header -->
    <div class="rapot-hero text-center position-relative no-print">
        <h1 class="display-4 fw-bold mb-4 lh-1">
            <i class="fas fa-award me-3"></i>
            RAPOT NILAI SISWA
        </h1>
        <div class="row g-4 justify-content-center mb-4">
            <div class="col-lg-3 col-md-6">
                <h5 class="mb-1">{{ $siswa->nama ?? 'Nama Siswa' }}</h5>
                <p class="mb-0 opacity-75">NIS: {{ $siswa->nis ?? '-' }}</p>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5>{{ $siswa->kelas->nama ?? '-' }}</h5>
                <p class="mb-0 opacity-75">Kelas</p>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5>{{ ucfirst($semesterLabel ?? 'Semua') }}</h5>
                <p class="mb-0 opacity-75">Periode</p>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5>{{ $rapotSummary['total_nilai'] ?? 0 }}</h5>
                <p class="mb-0 opacity-75">Penilaian</p>
            </div>
        </div>
        <div class="no-print">
            <form method="GET" class="d-inline">
                <select name="semester" onchange="this.form.submit()" class="form-select d-inline w-auto">
                    <option value="">Semua Semester</option>
                    <option value="ganjil" {{ request('semester') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="genap" {{ request('semester') == 'genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </form>
            <button onclick="window.print()" class="btn btn-success btn-lg ms-3 px-4">
                <i class="fas fa-print me-2"></i>Cetak Rapot
            </button>
            <a href="{{ route('siswa.nilai') }}" class="btn btn-outline-light btn-lg ms-2 px-4">
                <i class="fas fa-list me-2"></i>Daftar Nilai
            </a>
        </div>
    </div>

    @if($groupedNilai && $groupedNilai->isNotEmpty())
    <!-- Summary Stats -->
    <div class="rapot-stats row g-4 mb-5">
        <div class="col-md-3">
            <div class="text-center">
                <div class="final-grade grade-{{ strtolower($rapotSummary['gpa'] >= 85 ? 'a' : ($rapotSummary['gpa'] >= 75 ? 'b' : ($rapotSummary['gpa'] >= 65 ? 'c' : 'd'))) }}">
                    {{ number_format($rapotSummary['gpa'], 1) }}
                </div>
                <h6 class="mt-2 mb-0">Rata-rata Nilai</h6>
            </div>
        </div>
        <div class="col-md-2">
            <div class="text-center">
                <div class="h3 fw-bold text-success">{{ $rapotSummary['passed_subjects'] }}/{{ $rapotSummary['total_subjects'] }}</div>
                <h6 class="mt-2 mb-0 text-success">Mata Pelajaran Lulus</h6>
            </div>
        </div>
        <div class="col-md-2">
            <div class="text-center">
                <div class="h3 fw-bold text-info">{{ $rapotSummary['total_nilai'] }}</div>
                <h6 class="mt-2 mb-0">Total Penilaian</h6>
            </div>
        </div>
        <div class="col-md-2">
            <div class="text-center">
                <div class="h3 fw-bold text-warning">{{ $rapotSummary['tertinggi'] }}</div>
                <h6 class="mt-2 mb-0">Nilai Tertinggi</h6>
            </div>
        </div>
        <div class="col-md-3">
            <div class="text-center">
                <div class="h3 fw-bold text-danger">{{ $rapotSummary['terendah'] }}</div>
                <h6 class="mt-2 mb-0">Nilai Terendah</h6>
            </div>
        </div>
    </div>

    <!-- Mata Pelajaran -->
    @foreach($groupedNilai as $index => $group)
        <div class="mapel-card">
            <div class="p-4 border-bottom" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0);">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-1">
                            <i class="fas fa-book me-2 text-primary"></i>{{ $group['mapel']->nama }}
                        </i></h4>
                        <small class="text-muted">KKM: {{ $group['mapel']->kkm ?? 70 }} | Guru: {{ $group['mapel']->guru->nama ?? 'Tidak ditentukan' }}</small>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="h4 mb-1">{{ round($group['stats']['final_nilai'], 1) }}</div>
                        <div class="final-grade grade-{{ strtolower($group['stats']['final_grade']) }} fs-5">
                            {{ $group['stats']['final_grade'] }}
                        </div>
                        <small class="text-{{ $group['stats']['passed'] ? 'success' : 'danger' }}">
                            {{ $group['stats']['passed'] ? 'Lulus' : 'Remidi' }}
                        </small>
                    </div>
                    <div class="col-md-3 text-end">
                        <div class="h6 mb-0">Rata-rata: {{ round($group['stats']['avg'], 1) }}</div>
                        <div class="h6 mb-0 text-muted">{{ $group['stats']['count'] }} penilaian</div>
                    </div>
                </div>
            </div>
            <!-- Detail Nilai Accordion -->
            <div class="accordion accordion-flush" id="mapel{{ $index }}">
                <div class="accordion-item border-0">
                    <div class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#detail{{ $index }}">
                            <i class="fas fa-list me-2"></i>Lihat Detail Penilaian ({{ $group['stats']['count'] }} item)
                        </button>
                    </div>
                    <div id="detail{{ $index }}" class="accordion-collapse collapse" data-bs-parent="#mapel{{ $index }}">
                        <div class="accordion-body p-0">
                            @foreach($group['nilai_list']->sortBy('jenis') as $nilai)
                                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ ucfirst($nilai->jenis) }}</strong>
                                        <small class="d-block text-muted">{{ $nilai->created_at->translatedFormat('d M Y') }}</small>
                                    </div>
                                    <span class="badge grade-{{ strtolower($nilai->getGradeAttribute()) }} fs-6 px-3 py-2">
                                        {{ $nilai->nilai }} 
                                        <small class="ms-1">({{ $nilai->getGradeAttribute() }})</small>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!-- Breakdown Stats -->
            <div class="p-4 bg-light">
                <div class="row text-center">
                    <div class="col-4">
                        <small class="text-muted">Tugas</small>
                        <div class="h5 fw-bold">{{ round($group['stats']['tugas_avg'], 1) }}</div>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">UTS</small>
                        <div class="h5 fw-bold">{{ round($group['stats']['uts_avg'], 1) }}</div>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">UAS</small>
                        <div class="h5 fw-bold">{{ round($group['stats']['uas_avg'], 1) }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    @else
        <div class="text-center py-8">
            <i class="fas fa-file-alt fa-5x text-muted mb-4"></i>
            <h3>Belum Ada Data Rapot</h3>
            <p class="lead text-muted">Input nilai dari guru akan muncul disini.</p>
            <a href="{{ route('siswa.nilai') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-list me-2"></i>Kembali ke Nilai
            </a>
        </div>
    @endif
</div>

@endsection
