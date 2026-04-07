@extends('layouts.siswa')

@section('title', 'Nilai Saya')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
<h3 class="card-title">
                    <i class="fas fa-star me-2 text-warning"></i>
                    Nilai & Rapot Saya
                </h3>
                @if(isset($siswa))
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <p class="mb-1"><strong>{{ $siswa->nama ?? '-' }}</strong></p>
                        <small class="text-muted">NIS: {{ $siswa->nis ?? '-' }} | {{ $siswa->kelas->nama ?? '-' }}</small>
                    </div>
                    <a href="{{ route('siswa.rapot') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-file-pdf me-2"></i>Lihat Rapot
                    </a>
                </div>
                @endif
            </div>
            <div class="card-body">
                <!-- Filter & Summary -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <form method="GET" action="{{ route('siswa.nilai.index') }}">
                            <select name="semester" class="form-control" onchange="this.form.submit()">
                                <option value="">Semua Semester</option>
                                <option value="ganjil" {{ strtolower(request('semester', '')) == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="genap" {{ strtolower(request('semester', '')) == 'genap' ? 'selected' : '' }}>Genap</option>
                            </select>
                        </form>
                    </div>
                    @if(isset($rapotSummary))
                    <div class="col-md-6 text-end">
                        <h4 class="text-primary mb-1">{{ $rapotSummary['gpa'] }}</h4>
                        <small class="text-muted">{{ ucfirst($semesterLabel) }} | {{ $rapotSummary['passed_subjects'] }}/{{ $rapotSummary['total_subjects'] }} Lulus</small>
                    </div>
                    @endif
                </div>

                @if($nilai->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Nilai</th>
                                <th>Jenis</th>
                                <th>Semester</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($nilai as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->mapel->nama ?? '-' }}</td>
                                <td>{{ $item->guru->nama ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->nilai >= 75 ? 'success' : 'danger' }}">
                                        {{ $item->nilai }}
                                    </span>
                                </td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ ucfirst(strtolower($item->semester ?? '')) }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Ringkasan Nilai -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <h5>Ringkasan Nilai</h5>
                            @if(isset($rapotSummary))
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h4 fw-bold text-primary">{{ $rapotSummary['total_subjects'] }}</div>
                                        <small>Mata Pelajaran</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h4 fw-bold text-success">{{ $rapotSummary['passed_subjects'] }}</div>
                                        <small>Lulus</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h4 fw-bold text-info">{{ $rapotSummary['tertinggi'] }}</div>
                                        <small>Max</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="h4 fw-bold text-warning">{{ $rapotSummary['terendah'] }}</div>
                                        <small>Min</small>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-info">
                    <p>Belum ada data nilai. Silakan hubungi guru atau administrator.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
