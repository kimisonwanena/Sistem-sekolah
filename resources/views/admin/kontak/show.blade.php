@extends('layouts.admin')

@section('title', 'Detail Pesan Kontak')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pesan Kontak</h1>
        <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Pengirim</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Nama:</strong></td>
                            <td>{{ $kontak->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $kontak->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Subjek:</strong></td>
                            <td>{{ $kontak->subjek }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal:</strong></td>
                            <td>{{ $kontak->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                @if($kontak->is_read)
                                    <span class="badge badge-success">Dibaca</span>
                                @else
                                    <span class="badge badge-warning">Belum Dibaca</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Isi Pesan</h6>
        </div>
        <div class="card-body">
            <div class="p-3 bg-light rounded">
                {!! nl2br(e($kontak->pesan)) !!}
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Aksi</h6>
        </div>
        <div class="card-body">
            <a href="mailto:{{ $kontak->email }}?subject=Re: {{ $kontak->subjek }}" class="btn btn-primary">
                <i class="fas fa-reply"></i> Balas via Email
            </a>
            
            <form action="{{ route('admin.kontak.destroy', $kontak) }}" method="POST" class="d-inline ml-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                    <i class="fas fa-trash"></i> Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Mark as read when viewing
@if(!$kontak->is_read)
fetch('{{ route("admin.kontak.show", $kontak) }}', {
    method: 'PATCH',
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({is_read: true})
});
@endif
</script>
@endpush
@endsection