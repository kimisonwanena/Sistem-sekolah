@extends('layouts.guru')

@section('title', 'Edit Nilai')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Edit Nilai</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('guru.nilai.update', $nilai->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="siswa_id">Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-control" required>
                            @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ $nilai->siswa_id == $siswa->id ? 'selected' : '' }}>{{ $siswa->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="mapel_id">Mata Pelajaran</label>
                        <select name="mapel_id" id="mapel_id" class="form-control" required>
                            @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}" {{ $nilai->mapel_id == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nilai">Nilai</label>
                        <input type="number" name="nilai" id="nilai" class="form-control" step="0.01" min="0" max="100" value="{{ $nilai->nilai }}" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis">Jenis</label>
                        <select name="jenis" id="jenis" class="form-control" required>
                            <option value="tugas" {{ $nilai->jenis == 'tugas' ? 'selected' : '' }}>Tugas</option>
                            <option value="uh" {{ $nilai->jenis == 'uh' ? 'selected' : '' }}>UH</option>
                            <option value="uts" {{ $nilai->jenis == 'uts' ? 'selected' : '' }}>UTS</option>
                            <option value="uas" {{ $nilai->jenis == 'uas' ? 'selected' : '' }}>UAS</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <input type="text" name="semester" id="semester" class="form-control" value="{{ $nilai->semester }}" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control">{{ $nilai->keterangan }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('guru.nilai.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
