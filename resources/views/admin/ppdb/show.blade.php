@extends('layouts.admin')

@section('title', 'Detail PPDB')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail PPDB</h2>
        <a href="{{ route('admin.ppdb.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Data Siswa</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Nama Lengkap</th>
                            <td>: {{ $ppdb->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>: {{ $ppdb->nik }}</td>
                        </tr>
                        <tr>
                            <th>Tempat, Tanggal Lahir</th>
                            <td>: {{ $ppdb->tempat_lahir }}, {{ $ppdb->tgl_lahir->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>: {{ $ppdb->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>: {{ $ppdb->alamat }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>: {{ $ppdb->no_telp }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: {{ $ppdb->email }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Data Orang Tua/Wali</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Nama Orang Tua/Wali</th>
                            <td>: {{ $ppdb->nama_ortu }}</td>
                        </tr>
                        <tr>
                            <th>No. HP Orang Tua</th>
                            <td>: {{ $ppdb->no_telp_ortu }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Data Asal Sekolah</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Asal Sekolah (SD/MI)</th>
                            <td>: {{ $ppdb->asal_sekolah }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- BERKAS PENUNJANG --}}
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Berkas Pendukung</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($ppdb->ijazah_path)
                        <div class="col-md-6 mb-3">
                            <strong>Ijazah:</strong> 
                            <a href="{{ asset('storage/' . $ppdb->ijazah_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                        @endif
                        
                        @if($ppdb->akta_lahir_path)
                        <div class="col-md-6 mb-3">
                            <strong>Akta Lahir:</strong> 
                            <a href="{{ asset('storage/' . $ppdb->akta_lahir_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                        @endif
                        
                        @if($ppdb->ktp_ortu_path)
                        <div class="col-md-6 mb-3">
                            <strong>KTP Ortu:</strong> 
                            <a href="{{ asset('storage/' . $ppdb->ktp_ortu_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                        @endif
                        
                        @if($ppdb->kk_path)
                        <div class="col-md-6 mb-3">
                            <strong>KK:</strong> 
                            <a href="{{ asset('storage/' . $ppdb->kk_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                        @endif
                        
                        @if(!$ppdb->ijazah_path && !$ppdb->akta_lahir_path && !$ppdb->ktp_ortu_path && !$ppdb->kk_path)
                        <div class="col-12">
                            <span class="text-muted">❌ Tidak ada berkas yang diupload</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Status Pendaftaran</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Status</th>
                            <td>: 
                                @if($ppdb->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                                @elseif($ppdb->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                                @else
                                <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Daftar</th>
                            <td>: {{ $ppdb->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                        @if($ppdb->catatan)
                        <tr>
                            <th>Catatan</th>
                            <td>: {{ $ppdb->catatan }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($ppdb->status == 'pending')
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    <!-- Button trigger modal approve -->
                    <button type="button" class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="fas fa-check"></i> Approve & Buat Akun
                    </button>
                    
                    <!-- Button trigger modal reject -->
                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times"></i> Reject
                    </button>
                </div>
            </div>

            <!-- Delete Form -->
            <div class="card mt-3">
                <div class="card-body">
                    <form action="{{ route('admin.ppdb.destroy', $ppdb->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fas fa-trash"></i> Hapus Data
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Approve -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve PPDB</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ppdb.approve', $ppdb->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Anda akan menyetujui pendaftaran <strong>{{ $ppdb->nama_lengkap }}</strong> dan membuat akun siswa.</p>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Akun Siswa <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="8">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">Pilih Kelas <span class="text-danger">*</span></label>
                        <select class="form-select" id="kelas_id" name="kelas_id" required>
                            <option value="">Pilih Kelas</option>
                            @foreach(\App\Models\Kelas::all() as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama }} - {{ $kelas->tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3"><i class="fas fa-bell"></i> Kirim Notifikasi</h6>
                    
                    <div class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="send_email_approve" name="send_email" value="1" checked>
                            <label class="form-check-label" for="send_email_approve">
                                <i class="fas fa-envelope"></i> Kirim Email ke Siswa
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="send_whatsapp_approve" name="send_whatsapp" value="1" checked>
                            <label class="form-check-label" for="send_whatsapp_approve">
                                <i class="fab fa-whatsapp"></i> Kirim WhatsApp ke Orang Tua
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Approve & Kirim Notifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject PPDB</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ppdb.reject', $ppdb->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Anda akan menolak pendaftaran <strong>{{ $ppdb->nama_lengkap }}</strong>.</p>
                    
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3" required></textarea>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3"><i class="fas fa-bell"></i> Kirim Notifikasi</h6>
                    
                    <div class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="send_email_reject" name="send_email" value="1" checked>
                            <label class="form-check-label" for="send_email_reject">
                                <i class="fas fa-envelope"></i> Kirim Email ke Siswa
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="send_whatsapp_reject" name="send_whatsapp" value="1" checked>
                            <label class="form-check-label" for="send_whatsapp_reject">
                                <i class="fab fa-whatsapp"></i> Kirim WhatsApp ke Orang Tua
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Reject & Kirim Notifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
