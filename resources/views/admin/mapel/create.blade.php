@extends('layouts.admin')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-book-medical me-2"></i> Tambah Mata Pelajaran
                </h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.mapel.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Mapel</label>
                        <input type="text"
                               name="kode"
                               class="form-control"
                               placeholder="Contoh: MTK01"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Mapel</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               placeholder="Contoh: Matematika"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">KKM</label>
                        <input type="number"
                               name="kkm"
                               class="form-control"
                               value="75"
                               min="0"
                               max="100"
                               required>
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('admin.mapel.index') }}" 
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" 
                                class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Simpan Mapel
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection