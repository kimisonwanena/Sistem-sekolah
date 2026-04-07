@extends('layouts.admin')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-calendar-plus me-2"></i> Tambah Data Jadwal
                </h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.jadwal.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- Kelas GROUPED by Tingkat -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kelas</label>
                            <select name="kelas_id" class="form-select" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $tingkat => $kelasGroup)
                                    <optgroup label="Kelas {{ $tingkat }}">
                                        @foreach($kelasGroup as $k)
                                            <option value="{{ $k->id }}">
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
                                <option value="">Pilih Mapel</option>
                                @foreach($mapels as $m)
                                <option value="{{ $m->id }}">{{ $m->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Guru -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Guru</label>
                            <select name="guru_id" class="form-select" required>
                                <option value="">Pilih Guru</option>
                                @foreach($gurus as $g)
                                <option value="{{ $g->id }}">{{ $g->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Hari -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Hari</label>
                            <select name="hari" class="form-select" required>
                                <option value="">Pilih Hari</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                            </select>
                        </div>

                        <!-- Jam Mulai -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jam Mulai</label>
                            <input type="time" 
                                   name="jam_mulai" 
                                   class="form-control" 
                                   required>
                        </div>

                        <!-- Jam Selesai -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jam Selesai</label>
                            <input type="time" 
                                   name="jam_selesai" 
                                   class="form-control" 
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
                            <i class="fas fa-save me-1"></i> Simpan Jadwal
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection
