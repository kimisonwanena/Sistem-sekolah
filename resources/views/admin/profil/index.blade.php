
@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header p-4 rounded-4" style="background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);">
                <h2 class="fw-bold text-white mb-1">
                    <i class="fas fa-user-circle me-2"></i>Profil Admin
                </h2>
                <p class="text-white-50 mb-0">
                    Kelola data profil dan foto Anda
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mb-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body text-center">
                        @if($user->foto)
                            <img src="{{ asset('storage/foto_admin/' . $user->foto) }}" 
                                 alt="Foto Profil" 
                                 class="rounded-circle mb-3"
                                 style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #0d6efd;">
                        @else
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 150px; height: 150px;">
                                <i class="fas fa-user text-white" style="font-size: 60px;"></i>
                            </div>
                        @endif
                        
                        <div>
                            <label class="btn btn-primary btn-sm cursor-pointer" for="foto-upload">
                                <i class="fas fa-camera me-1"></i> Ganti Foto
                            </label>
                            <input type="file" id="foto-upload" name="foto" class="d-none" accept="image/*" onchange="this.form.submit()">
                            <input type="hidden" name="submit_type" value="foto">
                        </div>
                        <small class="text-muted d-block mt-2">Klik untuk upload foto baru</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                        <h5 class="mb-0 text-white"><i class="fas fa-edit me-2"></i>Edit Profil</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly>
                        </div>
                        <hr>
                        <h6 class="mb-3">Ubah Password (opsional)</h6>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi password">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .dashboard-header { box-shadow: 0 10px 30px rgba(13, 110, 253, 0.3); }
    .form-label { font-weight: 500; color: #333; }
    .form-control { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
    .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25); }
    .btn-primary { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); border: none; padding: 10px 25px; border-radius: 8px; font-weight: 600; }
    .btn-primary:hover { background: linear-gradient(135deg, #0b5ed7 0%, #0caebe 100%); }
    .cursor-pointer { cursor: pointer; }
</style>

<script>
    document.getElementById('foto-upload').addEventListener('change', function() {
        this.form.submit_type.value = 'foto';
    });
</script>
@endsection

