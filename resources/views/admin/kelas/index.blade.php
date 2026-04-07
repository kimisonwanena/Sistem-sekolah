@extends('layouts.admin')

@section('title', 'Data Kelas')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-door-open me-2"></i> Data Kelas
                </h3>
                <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Kelas
                </a>
            </div>

            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Wali Kelas</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelas as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item->nama }}</strong></td>
                                <td>{{ $item->tingkat }}</td>
                                <td>{{ $item->walikelas->nama ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.kelas.show', $item->id) }}" 
                                       class="btn btn-sm btn-info" title="Lihat">
                                       <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.kelas.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                       <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.kelas.destroy', $item->id) }}" 
                                          method="POST" 
                                          class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger btn-delete" 
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak ada data kelas
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (confirm('Yakin hapus data kelas ini?')) {
                const form = this.closest('.delete-form');
                form.submit();
            }
        });
    });
});
</script>
@endsection