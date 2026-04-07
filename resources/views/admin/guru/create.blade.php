@extends('layouts.admin')

@section('title', 'Tambah Guru')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Guru</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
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
                            <img id="img-preview" src="#" alt="Preview Foto" style="max-width: 200px; display: none;" class="img-thumbnail">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nip">NIP <span class="text-danger">*</span></label>
                                <input type="text" name="nip" id="nip" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="nama" id="nama" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tgl_lahir">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jk">Jenis Kelamin</label>
                                <select name="jk" id="jk" class="form-control">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mapel_id">Mata Pelajaran</label>
                                <select name="mapel_id" id="mapel_id" class="form-control">
                                    <option value="">Pilih Mata Pelajaran</option>
                                    @foreach(\App\Models\Mapel::all() as $mapel)
                                    <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" class="form-control"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="no_telp">No. Telp</label>
                        <input type="text" name="no_telp" id="no_telp" class="form-control">
                    </div>
                    
                    <!-- Data Kepegawaian -->
                    <h5 class="mb-3 mt-4">Data Kepegawaian</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status_pegawai">Status Pegawai</label>
                                <select name="status_pegawai" id="status_pegawai" class="form-control">
                                    <option value="">Pilih Status Pegawai</option>
                                    <option value="Tetap">Tetap (PNS)</option>
                                    <option value="Kontrak">Kontrak</option>
                                    <option value="Honorer">Honorer</option>
                                    <option value="GTT">Guru Tidak Tetap (GTT)</option>
                                    <option value="GTY">Guru Tamu (GTY)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pangkat_golang">Pangkat/Golongan Ruang</label>
                                <select name="pangkat_golang" id="pangkat_golang" class="form-control">
                                    <option value="">Pilih Pangkat/Golongan</option>
                                    <option value="I/a">I/a (Juru Muda)</option>
                                    <option value="I/b">I/b (Juru Muda Tingkat I)</option>
                                    <option value="I/c">I/c (Juru)</option>
                                    <option value="I/d">I/d (Juru Tingkat I)</option>
                                    <option value="II/a">II/a (Pengatur Muda)</option>
                                    <option value="II/b">II/b (Pengatur Muda Tingkat I)</option>
                                    <option value="II/c">II/c (Pengatur)</option>
                                    <option value="II/d">II/d (Pengatur Tingkat I)</option>
                                    <option value="III/a">III/a (Penata Muda)</option>
                                    <option value="III/b">III/b (Penata Muda Tingkat I)</option>
                                    <option value="III/c">III/c (Penata)</option>
                                    <option value="III/d">III/d (Penata Tingkat I)</option>
                                    <option value="IV/a">IV/a (Pembina)</option>
                                    <option value="IV/b">IV/b (Pembina Tingkat I)</option>
                                    <option value="IV/c">IV/c (Pembina Utama Muda)</option>
                                    <option value="IV/d">IV/d (Pembina Utama Madya)</option>
                                    <option value="IV/e">IV/e (Pembina Utama)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_cpns">No. SK Nº PNS</label>
                                <input type="text" name="no_sk_cpns" id="no_sk_cpns" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_kontrak">No. SK Kontrak</label>
                                <input type="text" name="no_sk_kontrak" id="no_sk_kontrak" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_honor">No. SK Honor Pertama</label>
                                <input type="text" name="no_sk_honor" id="no_sk_honor" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_sk_terait">No. SK Teraikir</label>
                                <input type="text" name="no_sk_terait" id="no_sk_terait" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="pendidikan_terakhir">Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" id="pendidikan_terakhir" class="form-control">
                            <option value="">Pilih Pendidikan Terakhir</option>
                            <option value="SMA/SMK">SMA/SMK</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="D4/S1">D4/S1 (Sarjana)</option>
                            <option value="S2">S2 (Magister)</option>
                            <option value="S3">S3 (Doktor)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan</button>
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
