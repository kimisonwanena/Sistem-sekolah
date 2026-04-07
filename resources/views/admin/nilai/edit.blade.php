@extends('layouts.admin')

@section('title', 'Edit Nilai')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i> Edit Data Nilai
                </h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.nilai.update', $nilai->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <!-- Siswa -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Siswa</label>
                            <select name="siswa_id" class="form-select" required>
                                @forelse($siswa as $s)
                                <option value="{{ $s->id }}" 
                                    {{ $nilai->siswa_id == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama }} - {{ $s->kelas->nama ?? 'Belum Kelas' }}
                                </option>
                                @empty
                                <option value="">Tidak ada siswa</option>
                                @endforelse
                            </select>
                        </div>

                        <!-- Mapel -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select" required>
                                @foreach($mapel as $m)
                                <option value="{{ $m->id }}" 
                                    {{ $nilai->mapel_id == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Guru -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Guru</label>
                            <select name="guru_id" class="form-select" required>
                                @forelse($guru as $g)
                                <option value="{{ $g->id }}" 
                                    {{ $nilai->guru_id == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama }} - {{ $g->mapel->nama ?? 'Belum Mapel' }}
                                </option>
                                @empty
                                <option value="">Tidak ada guru</option>
                                @endforelse
                            </select>
                        </div>

                        <!-- Nilai -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nilai</label>
                            <input type="number" 
                                   name="nilai" 
                                   class="form-control" 
                                   step="0.01" 
                                   value="{{ $nilai->nilai }}" 
                                   required>
                        </div>

                        <!-- Jenis -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jenis</label>
                            <select name="jenis" class="form-select" required>
                                <option value="tugas" {{ $nilai->jenis == 'tugas' ? 'selected' : '' }}>Tugas</option>
                                <option value="uh" {{ $nilai->jenis == 'uh' ? 'selected' : '' }}>UH</option>
                                <option value="uts" {{ $nilai->jenis == 'uts' ? 'selected' : '' }}>UTS</option>
                                <option value="uas" {{ $nilai->jenis == 'uas' ? 'selected' : '' }}>UAS</option>
                            </select>
                        </div>

                        <!-- Semester -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Semester</label>
                            <input type="text" 
                                   name="semester" 
                                   class="form-control" 
                                   value="{{ $nilai->semester }}" 
                                   required>
                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Update Nilai
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection