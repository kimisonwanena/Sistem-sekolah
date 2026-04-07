@extends('layouts.admin')

@section('title', 'Edit Absensi Guru')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Edit Absensi Guru</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.absensi_guru.update', $absensiGuru->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="guru_id" class="form-label">Guru</label>
                        <select name="guru_id" id="guru_id" class="form-control" required>
                            @forelse($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ $absensiGuru->guru_id == $guru->id ? 'selected' : '' }}>{{ $guru->nama }} - {{ $guru->nip }}</option>
                            @empty
                            <option value="">Tidak ada guru</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $absensiGuru->tanggal }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="hari" class="form-label">Hari</label>
                        <select name="hari" id="hari" class="form-control" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin" {{ $absensiGuru->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                            <option value="Selasa" {{ $absensiGuru->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="Rabu" {{ $absensiGuru->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="Kamis" {{ $absensiGuru->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="Jumat" {{ $absensiGuru->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="Sabtu" {{ $absensiGuru->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            <option value="Minggu" {{ $absensiGuru->hari == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="hadir" {{ $absensiGuru->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="sakit" {{ $absensiGuru->status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="izin" {{ $absensiGuru->status == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="alpha" {{ $absensiGuru->status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ $absensiGuru->keterangan }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.absensi_guru.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

