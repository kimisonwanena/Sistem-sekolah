{{-- 
    ============================================================
    View Edit Guru - Formulir untuk mengedit data guru
    Halaman ini digunakan oleh admin untuk mengubah data guru
    ============================================================
--}}

{{-- Meng-extend layout utama admin --}}
@extends('layouts.admin')

{{-- Mengatur judul halaman --}}
@section('title', 'Edit Guru')

{{-- Mengisi konten utama halaman --}}
@section('content')
{{-- Container utama dengan row --}}
<div class="row">
    <div class="col-md-12">
        {{-- Card untuk form edit guru --}}
        <div class="card">
            {{-- Header card dengan judul --}}
            <div class="card-header">
                <h3>Edit Guru</h3>
            </div>
            {{-- Body card berisi form --}}
            <div class="card-body">
                {{-- Form untuk update data guru --}}
                {{-- Menggunakan method POST dengan override PUT untuk update --}}
                <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data">
                    {{-- CSRF token untuk keamanan --}}
                    @csrf
                    {{-- Method PUT untuk mengindikasikan update data --}}
                    @method('PUT')
                    
                    <!-- Data Utama -->
                    <h5 class="mb-3">Data Utama</h5>
                    
                    <!-- Foto Guru -->
                    <div class="form-group mb-4">
                        <label for="foto">Foto Guru</label>
                        <div class="custom-file">
                            <input type="file" name="foto" id="foto" class="custom-file-input" accept="image/*" onchange="previewImage(this)">
                            <label class="custom-file-label" for="foto">Pilih foto...</label>
                        </div>
                        <small class="text-muted">Format: JPG, PNG, GIF (Maks. 2MB)</small>
                        <div class="mt-2">
                            @if($guru->foto)
                                <img id="img-preview" src="{{ asset('storage/' . $guru->foto) }}" alt="Foto {{ $guru->nama }}" class="img-thumbnail" style="max-width: 200px;">
                            @else
                                <img id="img-preview" src="#" alt="Preview Foto" style="max-width: 200px; display: none;" class="img-thumbnail">
                            @endif
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            {{-- Form group untuk NIP --}}
                            <div class="form-group">
                                <label for="nip">NIP</label>
                                {{-- Input NIP dengan nilai default dari data guru --}}
                                <input type="text" name="nip" id="nip" class="form-control" value="{{ $guru->nip }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{-- Form group untuk Nama --}}
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                {{-- Input Nama dengan nilai default dari data guru --}}
                                <input type="text" name="nama" id="nama" class="form-control" value="{{ $guru->nama }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ $guru->tempat_lahir }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tgl_lahir">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" value="{{ $guru->tgl_lahir }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jk">Jenis Kelamin</label>
                                <select name="jk" id="jk" class="form-control">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ $guru->jk == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ $guru->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{-- Form group untuk Mata Pelajaran --}}
                            <div class="form-group">
                                <label for="mapel_id">Mata Pelajaran</label>
                                {{-- Dropdown untuk memilih mata pelajaran yang diampu --}}
                                <select name="mapel_id" id="mapel_id" class="form-control">
                                    <option value="">Pilih Mata Pelajaran</option>
                                    {{-- Loop untuk menampilkan semua mata pelajaran --}}
                                    @foreach(\App\Models\Mapel::all() as $mapel)
                                    {{-- Option dengan kondisi selected jika sama dengan mapel guru --}}
                                    <option value="{{ $mapel->id }}" {{ $guru->mapel_id == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Form group untuk Alamat --}}
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        {{-- Textarea untuk alamat guru --}}
                        <textarea name="alamat" id="alamat" class="form-control">{{ $guru->alamat }}</textarea>
                    </div>
                    
                    {{-- Form group untuk Nomor Telepon --}}
                    <div class="form-group">
                        <label for="no_telp">No. Telp</label>
                        {{-- Input nomor telepon --}}
                        <input type="text" name="no_telp" id="no_telp" class="form-control" value="{{ $guru->no_telp }}">
                    </div>
                    
                    <!-- Data Kepegawaian -->
                    <h5 class="mb-3 mt-4">Data Kepegawaian</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status_pegawai">Status Pegawai</label>
                                <select name="status_pegawai" id="status_pegawai" class="form-control">
                                    <option value="">Pilih Status Pegawai</option>
                                    <option value="Tetap" {{ $guru->status_pegawai == 'Tetap' ? 'selected' : '' }}>Tetap (PNS)</option>
                                    <option value="Kontrak" {{ $guru->status_pegawai == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                                    <option value="Honorer" {{ $guru->status_pegawai == 'Honorer' ? 'selected' : '' }}>Honorer</option>
                                    <option value="GTT" {{ $guru->status_pegawai == 'GTT' ? 'selected' : '' }}>Guru Tidak Tetap (GTT)</option>
                                    <option value="GTY" {{ $guru->status_pegawai == 'GTY' ? 'selected' : '' }}>Guru Tamu (GTY)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pangkat_golang">Pangkat/Golongan Ruang</label>
                                <select name="pangkat_golang" id="pangkat_golang" class="form-control">
                                    <option value="">Pilih Pangkat/Golongan</option>
                                    <option value="I/a" {{ $guru->pangkat_golang == 'I/a' ? 'selected' : '' }}>I/a (Juru Muda)</option>
                                    <option value="I/b" {{ $guru->pangkat_golang == 'I/b' ? 'selected' : '' }}>I/b (Juru Muda Tingkat I)</option>
                                    <option value="I/c" {{ $guru->pangkat_golang == 'I/c' ? 'selected' : '' }}>I/c (Juru)</option>
                                    <option value="I/d" {{ $guru->pangkat_golang == 'I/d' ? 'selected' : '' }}>I/d (Juru Tingkat I)</option>
                                    <option value="II/a" {{ $guru->pangkat_golang == 'II/a' ? 'selected' : '' }}>II/a (Pengatur Muda)</option>
                                    <option value="II/b" {{ $guru->pangkat_golang == 'II/b' ? 'selected' : '' }}>II/b (Pengatur Muda Tingkat I)</option>
                                    <option value="II/c" {{ $guru->pangkat_golang == 'II/c' ? 'selected' : '' }}>II/c (Pengatur)</option>
                                    <option value="II/d" {{ $guru->pangkat_golang == 'II/d' ? 'selected' : '' }}>II/d (Pengatur Tingkat I)</option>
                                    <option value="III/a" {{ $guru->pangkat_golang == 'III/a' ? 'selected' : '' }}>III/a (Penata Muda)</option>
                                    <option value="III/b" {{ $guru->pangkat_golang == 'III/b' ? 'selected' : '' }}>III/b (Penata Muda Tingkat I)</option>
                                    <option value="III/c" {{ $guru->pangkat_golang == 'III/c' ? 'selected' : '' }}>III/c (Penata)</option>
                                    <option value="III/d" {{ $guru->pangkat_golang == 'III/d' ? 'selected' : '' }}>III/d (Penata Tingkat I)</option>
                                    <option value="IV/a" {{ $guru->pangkat_golang == 'IV/a' ? 'selected' : '' }}>IV/a (Pembina)</option>
                                    <option value="IV/b" {{ $guru->pangkat_golang == 'IV/b' ? 'selected' : '' }}>IV/b (Pembina Tingkat I)</option>
                                    <option value="IV/c" {{ $guru->pangkat_golang == 'IV/c' ? 'selected' : '' }}>IV/c (Pembina Utama Muda)</option>
                                    <option value="IV/d" {{ $guru->pangkat_golang == 'IV/d' ? 'selected' : '' }}>IV/d (Pembina Utama Madya)</option>
                                    <option value="IV/e" {{ $guru->pangkat_golang == 'IV/e' ? 'selected' : '' }}>IV/e (Pembina Utama)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_cpns">No. SK Cpns</label>
                                <input type="text" name="no_sk_cpns" id="no_sk_cpns" class="form-control" value="{{ $guru->no_sk_cpns }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_kontrak">No. SK Kontrak</label>
                                <input type="text" name="no_sk_kontrak" id="no_sk_kontrak" class="form-control" value="{{ $guru->no_sk_kontrak }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_honor">No. SK Honor Pertama</label>
                                <input type="text" name="no_sk_honor" id="no_sk_honor" class="form-control" value="{{ $guru->no_sk_honor }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_terait">No. SK Teraikir</label>
                                <input type="text" name="no_sk_terait" id="no_sk_terait" class="form-control" value="{{ $guru->no_sk_terait }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="pendidikan_terakhir">Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" id="pendidikan_terakhir" class="form-control">
                            <option value="">Pilih Pendidikan Terakhir</option>
                            <option value="SMA/SMK" {{ $guru->pendidikan_terakhir == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                            <option value="D1" {{ $guru->pendidikan_terakhir == 'D1' ? 'selected' : '' }}>D1</option>
                            <option value="D2" {{ $guru->pendidikan_terakhir == 'D2' ? 'selected' : '' }}>D2</option>
                            <option value="D3" {{ $guru->pendidikan_terakhir == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="D4/S1" {{ $guru->pendidikan_terakhir == 'D4/S1' ? 'selected' : '' }}>D4/S1 (Sarjana)</option>
                            <option value="S2" {{ $guru->pendidikan_terakhir == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                            <option value="S3" {{ $guru->pendidikan_terakhir == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                        </select>
                    </div>
                    
                    {{-- Tombol submit untuk menyimpan perubahan --}}
                    <button type="submit" class="btn btn-primary">Update</button>
                    {{-- Tombol kembali ke daftar guru --}}
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewImage(input) {
    var preview = document.getElementById('img-preview');
    var file = input.files[0];
    
    if (file) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
}

// Update custom file input label
document.querySelector('.custom-file-input').addEventListener('change', function(e) {
    var fileName = e.target.files[0].name;
    var label = e.target.nextElementSibling;
    label.textContent = fileName;
});
</script>
@endsection
