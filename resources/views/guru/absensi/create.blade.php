{{-- 
    =================================================================
    Halaman Create Absensi Guru - SMPN KUTIME
    Halaman untuk membuat/mencatat absensi siswa baru
    =================================================================
--}}

{{-- Extends layout guru.blade.php --}}
@extends('layouts.guru')

{{-- Section title: Judul halaman --}}
@section('title', 'Catat Absensi')

{{-- Section content: Konten utama halaman --}}
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            {{-- Card Header: Judul form --}}
            <div class="card-header">
                <h3>Catat Absensi Siswa</h3>
            </div>
            
            {{-- Card Body: Form input absensi --}}
            <div class="card-body">
                {{-- ============================================================
                STEP 1: Form Pilih Kelas dan Mata Pelajaran
                Menggunakan method GET untuk mengambil parameter filter
                Form ini berfungsi untuk memilih kelas dan mapel terlebih dahulu
                sebelum menampilkan siswa yang akan diabsen
                ============================================================ --}}
                <form action="{{ route('guru.absensi.create') }}" method="GET" id="kelasMapelForm">
                    <div class="row">
                        {{-- ============================================================
                        Input Select: Kategori Kelas
                        Opsi: Kelas Umum (VII), IPS (VIII, IX), IPA (VIII, IX)
                        onchange="toggleKelasSelect()" untuk menampilkan field yang sesuai
                        ============================================================ --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="kategori_kelas">Kategori Kelas</label>
                                <select name="kategori_kelas" id="kategori_kelas" class="form-control" onchange="toggleKelasSelect()">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="umum" {{ (isset($selectedKategori) && $selectedKategori == 'umum') ? 'selected' : '' }}>Kelas Umum (VII)</option>
                                    <option value="ips" {{ (isset($selectedKategori) && $selectedKategori == 'ips') ? 'selected' : '' }}>Kelas IPS (VIII, IX)</option>
                                    <option value="ipa" {{ (isset($selectedKategori) && $selectedKategori == 'ipa') ? 'selected' : '' }}>Kelas IPA (VIII, IX)</option>
                                </select>
                            </div>
                        </div>
                        
                        {{-- ============================================================
                        Input Select: Kelas Umum (VII)
                        Ditampilkan hanya jika kategori 'umum' dipilih
                        Menggunakan style="display:none;" untuk menyembunyikan secara default
                        ============================================================ --}}
                        <div class="col-md-4 kelas-select" id="kelasUmumDiv" style="display:none;">
                            <div class="form-group">
                                <label for="kelas_id_umum">Pilih Kelas</label>
                                <select name="kelas_id" id="kelas_id_umum" class="form-control" onchange="document.getElementById('kelasMapelForm').submit()">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelasUmum as $k)
                                    <option value="{{ $k->id }}" {{ $selectedKelas && $selectedKelas->id == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        {{-- Input Select: Kelas IPS (VIII, IX) --}}
                        <div class="col-md-4 kelas-select" id="kelasIpsDiv" style="display:none;">
                            <div class="form-group">
                                <label for="kelas_id_ips">Pilih Kelas IPS</label>
                                <select name="kelas_id" id="kelas_id_ips" class="form-control" onchange="document.getElementById('kelasMapelForm').submit()">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelasIps as $k)
                                    <option value="{{ $k->id }}" {{ $selectedKelas && $selectedKelas->id == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        {{-- Input Select: Kelas IPA (VIII, IX) --}}
                        <div class="col-md-4 kelas-select" id="kelasIpaDiv" style="display:none;">
                            <div class="form-group">
                                <label for="kelas_id_ipa">Pilih Kelas IPA</label>
                                <select name="kelas_id" id="kelas_id_ipa" class="form-control" onchange="document.getElementById('kelasMapelForm').submit()">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelasIpa as $k)
                                    <option value="{{ $k->id }}" {{ $selectedKelas && $selectedKelas->id == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        {{-- ============================================================
                        Input Select: Mata Pelajaran
                        Dielompokkan berdasarkan kategori: Umum, IPS, IPA
                        Menggunakan <optgroup> untuk pengelompokan
                        ============================================================ --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="mapel_id">Mata Pelajaran</label>
                                <select name="mapel_id" id="mapel_id" class="form-control" onchange="document.getElementById('kelasMapelForm').submit()">
                                    <option value="">-- Pilih Mata Pelajaran --</option>
                                    <optgroup label="Mata Pelajaran Umum">
                                        @foreach($mapelUmum as $m)
                                        <option value="{{ $m->id }}" {{ $selectedMapel && $selectedMapel->id == $m->id ? 'selected' : '' }}>
                                            {{ $m->nama }}
                                        </option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Mata Pelajaran IPS">
                                        @foreach($mapelIps as $m)
                                        <option value="{{ $m->id }}" {{ $selectedMapel && $selectedMapel->id == $m->id ? 'selected' : '' }}>
                                            {{ $m->nama }}
                                        </option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Mata Pelajaran IPA">
                                        @foreach($mapelIpa as $m)
                                        <option value="{{ $m->id }}" {{ $selectedMapel && $selectedMapel->id == $m->id ? 'selected' : '' }}>
                                            {{ $m->nama }}
                                        </option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>

                {{-- ============================================================
                STEP 2: Form Input Absensi
                Ditampilkan hanya jika $selectedKelas dan $selectedMapel sudah dipilih
                Menggunakan method POST untuk menyimpan data absensi
                ============================================================ --}}
                @if($selectedKelas && $selectedMapel)
                <hr>
                <form action="{{ route('guru.absensi.store') }}" method="POST" id="absensiForm">
                    @csrf
                    {{-- Hidden input: Menggabungkan kelas_id dan mapel_id menjadi jadwal_id --}}
                    <input type="hidden" name="jadwal_id" value="{{ $selectedKelas->id }}-{{ $selectedMapel->id }}">
                    
                    <div class="row">
                        {{-- Input Tanggal: Tanggal absensi (default: hari ini) --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required onchange="updateHari()">
                            </div>
                        </div>
                        
                        {{-- Select Hari: Hari absensi (otomatis terisi berdasarkan tanggal) --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="hari">Hari</label>
                                <select name="hari" id="hari" class="form-control" required>
                                    <option value="">Pilih Hari</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>
                            </div>
                        </div>
                        
                        {{-- Tombol Tandai Semua Hadir: Fitur shortcut --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-success btn-block" onclick="setAllHadir()">
                                    <i class="fas fa-check"></i> Tandai Semua Hadir
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Info Kelas dan Mapel yang dipilih --}}
                    <div class="mt-3 mb-3">
                        <strong>Kelas: {{ $selectedKelas->nama }}</strong><br>
                        <strong>Kategori: {{ strtoupper($selectedKelas->kategori) }}</strong><br>
                        <strong>Mata Pelajaran: {{ $selectedMapel->nama }}</strong>
                    </div>

                    {{-- ============================================================
                    TABEL INPUT ABSENSI SISWA
                    Menampilkan semua siswa di kelas yang dipilih
                    Setiap siswa memiliki dropdown status dan input keterangan
                    ============================================================ --}}
                    @if(count($siswas) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Siswa</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswas as $siswa)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $siswa->nama }}
                                        {{-- Hidden input: Menyimpan student_id untuk setiap baris --}}
                                        <input type="hidden" name="absensi[{{ $loop->index }}][siswa_id]" value="{{ $siswa->id }}">
                                    </td>
                                    <td>
                                        {{-- Select: Status absensi (hadir/sakit/izin/alpha) --}}
                                        <select name="absensi[{{ $loop->index }}][status]" class="form-control status-select" required>
                                            <option value="hadir">Hadir</option>
                                            <option value="sakit">Sakit</option>
                                            <option value="izin">Izin</option>
                                            <option value="alpha">Alpha</option>
                                        </select>
                                    </td>
                                    <td>
                                        {{-- Input text: Keterangan opsional --}}
                                        <input type="text" name="absensi[{{ $loop->index }}][keterangan]" class="form-control" placeholder="Keterangan (opsional)">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Tombol Simpan dan Kembali --}}
                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Absensi
                        </button>
                        <a href="{{ route('guru.absensi.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                    @else
                    {{-- Pesan jika tidak ada siswa di kelas --}}
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Tidak ada siswa di kelas ini.
                    </div>
                    @endif
                </form>
                @else
                {{-- Pesan panduan jika belum memilih kelas dan mapel --}}
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Silakan pilih kategori kelas dan mata pelajaran terlebih dahulu untuk melihat siswa.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Section scripts: JavaScript untuk fungsi interaktif --}}
@section('scripts')
<script>
{{-- ============================================================
JavaScript: toggleKelasSelect()
Fungsi untuk menampilkan/sembunyikan dropdown kelas berdasarkan kategori
Dipanggil saat kategori kelas berubah (onchange)
============================================================ --}}
function toggleKelasSelect() {
    var kategori = document.getElementById('kategori_kelas').value;
    
    // Sembunyikan semua dropdown kelas
    document.getElementById('kelasUmumDiv').style.display = 'none';
    document.getElementById('kelasIpsDiv').style.display = 'none';
    document.getElementById('kelasIpaDiv').style.display = 'none';
    
    // Reset nilai semua select
    document.getElementById('kelas_id_umum').value = '';
    document.getElementById('kelas_id_ips').value = '';
    document.getElementById('kelas_id_ipa').value = '';
    
    // Tampilkan dropdown sesuai kategori yang dipilih
    if (kategori == 'umum') {
        document.getElementById('kelasUmumDiv').style.display = 'block';
    } else if (kategori == 'ips') {
        document.getElementById('kelasIpsDiv').style.display = 'block';
    } else if (kategori == 'ipa') {
        document.getElementById('kelasIpaDiv').style.display = 'block';
    }
}

{{-- ============================================================
JavaScript: updateHari()
Fungsi untuk otomatis mengisi field hari berdasarkan tanggal yang dipilih
Dipanggil saat input tanggal berubah (onchange)
============================================================ --}}
function updateHari() {
    var tanggal = document.getElementById('tanggal').value;
    if (tanggal) {
        var date = new Date(tanggal);
        var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        document.getElementById('hari').value = days[date.getDay()];
    }
}

{{-- ============================================================
JavaScript: setAllHadir()
Fungsi untuk menandai semua siswa sebagai hadir
Dipanggil saat tombol "Tandai Semua Hadir" diklik
============================================================ --}}
function setAllHadir() {
    var selects = document.querySelectorAll('.status-select');
    selects.forEach(function(select) {
        select.value = 'hadir';
    });
}

// =============================================================
// Inisialisasi saat halaman dimuat
// =============================================================
document.addEventListener('DOMContentLoaded', function() {
    updateHari(); // Set hari berdasarkan tanggal default
    
    // Tampilkan dropdown kelas sesuai kategori yang sudah dipilih sebelumnya
    var selectedKategori = '{{ isset($selectedKategori) ? $selectedKategori : '' }}';
    if (selectedKategori) {
        document.getElementById('kategori_kelas').value = selectedKategori;
        toggleKelasSelect();
    }
});
</script>
@endsection
