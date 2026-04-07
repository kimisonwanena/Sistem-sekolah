@extends('layouts.admin')

@section('title', 'Edit Jadwal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i> Edit Data Jadwal
                </h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <!-- Kelas GROUPED by Tingkat -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kelas</label>
                            <select name="kelas_id" class="form-select" required>
                                @foreach($kelas as $tingkat => $kelasGroup)
                                    <optgroup label="Kelas {{ $tingkat }}">
                                        @foreach($kelasGroup as $k)
                                            <option value="{{ $k->id }}"
                                                {{ $jadwal->kelas_id == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama }} ({{ strtoupper($k->kategori) }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <!-- Mapel -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select" required>
                                @foreach($mapels as $m)
                                <option value="{{ $m->id }}"
                                    {{ $jadwal->mapel_id == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Guru -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Guru</label>
                            <select name="guru_id" class="form-select" required>
                                @foreach($gurus as $g)
                                <option value="{{ $g->id }}"
                                    {{ $jadwal->guru_id == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Hari -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Hari</label>
                            <select name="hari" class="form-select" required>
                                <option value="Senin" {{ $jadwal->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                                <option value="Selasa" {{ $jadwal->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                <option value="Rabu" {{ $jadwal->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                <option value="Kamis" {{ $jadwal->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                <option value="Jumat" {{ $jadwal->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                <option value="Sabtu" {{ $jadwal->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            </select>
                        </div>

                        <!-- Jam Mulai -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jam Mulai</label>
                            <input type="time"
                                   name="jam_mulai"
                                   class="form-control"
                                   value="{{ $jadwal->jam_mulai }}"
                                   required>
                        </div>

                        <!-- Jam Selesai -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jam Selesai</label>
                            <input type="time"
                                   name="jam_selesai"
                                   class="form-control"
                                   value="{{ $jadwal->jam_selesai }}"
                                   required>
                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <a href="{{ route('admin.jadwal.index') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit"
                                class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Update Jadwal
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection
