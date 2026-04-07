@extends('layouts.admin')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i> Edit Mata Pelajaran
                </h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Mapel</label>
                        <input type="text"
                               name="kode"
                               class="form-control"
                               value="{{ $mapel->kode }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Mapel</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ $mapel->nama }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">KKM</label>
                        <input type="number"
                               name="kkm"
                               class="form-control"
                               value="{{ $mapel->kkm }}"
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
                                class="btn btn-warning text-dark">
                            <i class="fas fa-save me-1"></i> Update Mapel
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection