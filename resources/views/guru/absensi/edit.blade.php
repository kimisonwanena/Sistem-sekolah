{{-- 
    =================================================================
    Halaman Edit Absensi Guru - SMPN KUTIME
    Halaman untuk mengedit/memperbarui data absensi siswa
    =================================================================
--}}

{{-- Extends layout guru.blade.php --}}
@extends('layouts.guru')

{{-- Section title: Judul halaman --}}
@section('title', 'Edit Absensi')

{{-- Section content: Konten utama halaman --}}
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            {{-- Card Header: Judul form --}}
            <div class="card-header">
                <h3>Edit Absensi</h3>
            </div>
            
            {{-- Card Body: Form edit absensi --}}
            <div class="card-body">
                {{-- ============================================================
                FORM EDIT ABSENSI
                Menggunakan method POST dengan @method('PUT') untuk update data
                Route: guru.absensi.update dengan parameter $absensi->id
                ============================================================ --}}
                <form action="{{ route('guru.absensi.update', $absensi->id) }}" method="POST">
                    @csrf
                    {{-- @method('PUT'): Method spoofing untuk HTTP PUT request --}}
                    @method('PUT')
                    
                    {{-- ============================================================
                    Input Select: Siswa
                    Dropdown untuk memilih siswa yang akan diupdate absensinya
                    Menggunakan @foreach untuk menampilkan semua opsi siswa
                    ============================================================ --}}
                    <div class="form-group">
                        <label for="siswa_id">Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-control" required>
                            @foreach($siswas as $siswa)
                            {{-- Selected: Jika id siswa sama dengan siswa_id di data absensi --}}
                            <option value="{{ $siswa->id }}" {{ $absensi->siswa_id == $siswa->id ? 'selected' : '' }}>{{ $siswa->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    {{-- Input Date: Tanggal absensi --}}
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $absensi->tanggal }}" required>
                    </div>
                    
                    {{-- ============================================================
                    Select Hari: Hari absensi
                    Menggunakan @if untuk menandai opsi yang sesuai dengan data lama
                    ============================================================ --}}
                    <div class="form-group">
                        <label for="hari">Hari</label>
                        <select name="hari" id="hari" class="form-control" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin" {{ $absensi->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                            <option value="Selasa" {{ $absensi->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="Rabu" {{ $absensi->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="Kamis" {{ $absensi->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="Jumat" {{ $absensi->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="Sabtu" {{ $absensi->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            <option value="Minggu" {{ $absensi->hari == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                        </select>
                    </div>
                    
                    {{-- ============================================================
                    Select Status: Status kehadiran
                    Opsi: Hadir, Sakit, Izin, Alpha
                    Menggunakan @if untuk menandai status saat ini
                    ============================================================ --}}
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="hadir" {{ $absensi->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="sakit" {{ $absensi->status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="izin" {{ $absensi->status == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="alpha" {{ $absensi->status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                        </select>
                    </div>
                    
                    {{-- Textarea Keterangan: Keterangan opsional --}}
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control">{{ $absensi->keterangan }}</textarea>
                    </div>
                    
                    {{-- Tombol Update dan Kembali --}}
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('guru.absensi.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
