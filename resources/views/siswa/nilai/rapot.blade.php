@extends('layouts.siswa')

@section('title', 'Rapot Siswa - Laporan Nilai')

@section('content')
<style>
/* Rapot Print Styles */
@media print {
    .no-print { display: none !important; }
    .rapot-header { page-break-inside: avoid; }
    body { font-size: 10pt; }
    .card { box-shadow: none; border: 1px solid #ddd; }
}

/* Rapot Modern Design */
.rapot-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 24px;
    color: white;
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 25px 50px rgba(102, 126, 234, 0.3);
}

.rapot-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    margin-bottom: 1.5rem;
    backdrop-filter: blur(10px);
}

.rapot-card:hover { transform: translateY(-5px); box-shadow: 0 30px 60px rgba(0,0,0,0.15); }

.grade-badge {
    font-size: 1.2rem;
    font-weight: bold;
    padding: 0.5rem 1rem;
    border-radius: 50px;
}

.grade-A { background: linear-gradient(135deg, #10b981, #34d399); color: white; }
.grade-B { background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; }
.grade-C { background: linear-gradient(135deg, #f97316, #fb923c); color: white; }
.grade-D, .grade-E { background: linear-gradient(135deg, #ef4444, #f87171); color: white; }

.summary-stat {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(20px);
    border-radius: 16px;
    padding: 1.5rem;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.3);
}

.gpa-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 2rem;
    font-weight: bold;
    color: white;
}

.subject-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem 1.5rem;
}

.nilai-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #eee;
}

.nilai-item:last-child { border-bottom: none; font-weight: bold; background: rgba(0,0,0,0.02); }

.btn-print { background: linear-gradient(135deg, #6c757d, #495057); border: none; color: white; }
</style>

<div class="container-fluid">
    <!-- Rapot Header -->
    <div class="rapot-hero text-center position-relative overflow-hidden no-print">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 100 100\"><defs><pattern id=\"grain\" width=\"100\" height=\"100\" patternUnits=\"userSpaceOnUse\"><circle cx=\"25\" cy=\"25\" r=\"1\" fill=\"%23ffffff\" opacity=\"0.1\"/><circle cx=\"75\" cy=\"75\" r=\"1.5\" fill=\"%23ffffff\" opacity=\"0.1\"/></pattern></defs><rect width=\"100\" height=\"100\" fill=\"url(%23grain)\"/></svg>'); opacity: 0.1;"></div>
        <div class="rapot-header">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-graduation-cap me-3"></i>
                RAPOT SISWA
            </h1>
            <div class="row justify-content-center g-3 mb-4">
                <div class="col-md-3">
                    <h5><i class="fas fa-user me-2"></i>{{ $siswa->nama ?? 'Nama Siswa' }}</h5>
                    <small class="opacity-75">NIS: {{ $siswa->nis ?? '-' }}</small>
                </div>
                <div class="col-md-2">
                    <h5>Kelas {{ $siswa->kelas->nama ?? '-' }}</h5>
                </div>
            <div class="col-md-2">
                    <h5>{{ ucfirst(strtolower($semesterLabel ?? '')) }}</h5>
                </div>
            </div>
            <!-- Add filter form if needed -->
            <form method="GET" action="{{ route('siswa.nilai.rapot') }}" class="d-inline ms-2">
                <select name="semester" class="form-control form-control-sm" onchange="this.form.submit()" style="width: auto;">
                    <option value="">Semua</option>
                    <option value="ganjil" {{ strtolower(request('semester', '')) == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="genap" {{ strtolower(request('semester', '')) == 'genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </form>
            <button onclick="window.print()" class="btn btn-print px-4 py-2 btn-lg ms-2">
                <i class="fas fa-print me-2"></i>Cetak Rapot (PDF)
            </button>
            <a href="{{ route('siswa.nilai.index') }}" class="btn btn-light ms-2 px-4 py-2 btn-lg">
                <i class="fas fa-list me-2"></i>Daftar Nilai
            </a>
        </div>
    </div>

    @if(isset($groupedNilai) && $groupedNilai->isNotEmpty())
        <!-- Summary Stats -->
        <div class="row mb-5 no-print">
            <div class="col-lg-3 col-md-6">
                <div class="summary-stat">
                    <div class="gpa-circle" style="background: {{ $rapotSummary['gpa'] >= 80 ? '#10b981' : ($rapotSummary['gpa'] >= 70 ? '#f59e0b' : '#ef4444') }}">
                        {{ $rapotSummary['gpa'] }}
                    </div>
                    <h5>IPK / GPA</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-stat">
                    <div class="h3 fw-bold text-primary">{{ $rapotSummary['passed_subjects'] }}/{{ $rapotSummary['total_subjects'] }}</div>
                    <h5>Mata Pelajaran Lulus</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-stat">
                    <div class="h3 fw-bold text-success">{{ $rapotSummary['total_nilai'] }}</div>
                    <h5>Total Penilaian</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-stat">
                    <div class="h4 text-info">{{ $rapotSummary['tertinggi'] }} <small>(Max)</small></div>
                    <div class="h6 text-muted">{{ $rapotSummary['terendah'] }} <small>(Min)</small></div>
                    <h6 class="mt-2 mb-0">Nilai Ekstrem</h6>
                </div>
            </div>
        </div>

        <!-- Mata Pelajaran Cards -->
        <div class="row">
            @foreach($groupedNilai as $group)
                <div class="col-lg-6 col-md-12">
                    <div class="rapot-card">
                        <div class="subject-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-book me-2"></i>{{ $group['mapel']->nama }}
                                    @if(!$group['stats']['passed'])
                                        <span class="badge bg-danger ms-2">REMEDI</span>
                                    @endif
                                </h5>
                                <div>
                                    <span class="grade-badge grade-{{ strtolower($group['stats']['final_grade']) }}">
                                        {{ $group['stats']['final_grade'] }}
                                    </span>
                                    <small class="ms-2">{{ $group['stats']['final_nilai'] }}</small>
                                </div>
                            </div>
                            <small class="opacity-75">KKM: {{ $group['mapel']->kkm ?? 70 }} | Guru: {{ $group['mapel']->guru->nama ?? '-' }}</small>
                        </div>
                        <div class="accordion" id="accordion{{ $loop->index }}">
                            <div class="accordion-item">
                                <div class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#nilai{{ $loop->index }}">
                                        <i class="fas fa-list me-2"></i>Detail Nilai ({{ $group['stats']['count'] }} item)
                                    </button>
                                </div>
                                <div id="nilai{{ $loop->index }}" class="accordion-collapse collapse show" data-bs-parent="#accordion{{ $loop->index }}">
                                    <div class="accordion-body p-0">
                                        @foreach($group['nilai_list']->sortBy('jenis') as $n)
                                            <div class="nilai-item {{ $loop->last ? 'border-top' : '' }}">
                                                <span><strong>{{ ucfirst($n->jenis) }}</strong></span>
                                                <span class="fw-bold badge bg-light text-dark">{{ $n->nilai }} ({{ $n->grade }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Stats Row -->
                        <div class="p-3 bg-light">
                            <div class="row text-center">
                                <div class="col-4">
                                    <small class="text-muted">Tugas</small>
                                    <div class="h6 mb-0">{{ $group['stats']['tugas_avg'] }}</div>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted">UTS</small>
                                    <div class="h6 mb-0">{{ $group['stats']['uts_avg'] }}</div>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted">UAS</small>
                                    <div class="h6 mb-0 fw-bold">{{ $group['stats']['uas_avg'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
            <h4>Belum ada data rapot</h4>
            <p>Pilih semester atau tunggu input nilai dari guru.</p>
            <a href="{{ route('siswa.nilai.index') }}" class="btn btn-primary">Lihat Daftar Nilai</a>
        </div>
    @endif
</div>

@endsection

