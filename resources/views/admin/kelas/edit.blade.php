@extends('layouts.admin')

@section('title', 'Edit Kelas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Edit Kelas</h4>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-sm btn-secondary">
                    Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kelas</label>
                        <input type="text" 
                               name="nama" 
                               class="form-control"
                               value="{{ $kelas->nama }}" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tingkat</label>
                        <select name="tingkat" class="form-select" required>
                            <option value="X" {{ $kelas->tingkat == 'X' ? 'selected' : '' }}>X</option>
                            <option value="XI" {{ $kelas->tingkat == 'XI' ? 'selected' : '' }}>XI</option>
                            <option value="XII" {{ $kelas->tingkat == 'XII' ? 'selected' : '' }}>XII</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Wali Kelas</label>
                        <select name="walikelas_id" class="form-select">
                            <option value="">Pilih Wali Kelas</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" 
                                    {{ $kelas->walikelas_id == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">
                            Update
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection