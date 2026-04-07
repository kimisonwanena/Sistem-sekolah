<?php
// Mengimpor Route facade untuk mendefinisikan routes
use Illuminate\Support\Facades\Route;
// Mengimpor Controller Admin untuk dashboard dan manajemen data
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MapelController;
// Alias untuk menghindari konflik nama controller
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\AbsensiGuruController;
use App\Http\Controllers\Admin\MateriController as AdminMateriController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\SiswaOrangTuaController;
use App\Http\Controllers\Admin\OsisController;
use App\Http\Controllers\Admin\MpkController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\EkstrakurikulerController as AdminEkstrakurikulerController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Http\Controllers\Admin\StrukturOrganisasiController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\KontakController;
// Mengimpor Controller Guru
use App\Http\Controllers\Guru\GaleriController as GuruGaleriController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\NilaiController as GuruNilaiController;
use App\Http\Controllers\Guru\MateriController as GuruMateriController;
use App\Http\Controllers\Guru\SiswaController as GuruSiswaController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\AbsensiGuruController as GuruAbsensiGuruController;
use App\Http\Controllers\Guru\JadwalController as GuruJadwalController;
use App\Http\Controllers\Guru\PengumumanController as GuruPengumumanController;
use App\Http\Controllers\Guru\LayananController as GuruLayananController;
use App\Http\Controllers\Guru\OsisController as GuruOsisController;
use App\Http\Controllers\Guru\EkstrakurikulerController as GuruEkstrakurikulerController;
use App\Http\Controllers\Guru\PrestasiController as GuruPrestasiController;
use App\Http\Controllers\Guru\StrukturOrganisasiController as GuruStrukturOrganisasiController;
use App\Http\Controllers\Guru\FasilitasController as GuruFasilitasController;
// Mengimpor Controller Siswa
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\NilaiController as SiswaNilaiController;
use App\Http\Controllers\Siswa\JadwalController as SiswaJadwalController;
use App\Http\Controllers\Siswa\AbsensiController as SiswaAbsensiController;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\MateriController as SiswaMateriController;
// Mengimpor Controller Auth dan Register
use App\Http\Controllers\Auth\RegisterController;
// Mengimpor Controller PPDB
use App\Http\Controllers\PpdbController;
// Mengimpor Controller Frontend
use App\Http\Controllers\FrontendController;

/**
 * ============================================================
 * ROUTES UNTUK FRONTEND (PUBLIK - TANPA LOGIN)
 * ============================================================
 */

// Route halaman utama/beranda
Route::get('/', [FrontendController::class, 'beranda'])->name('beranda');

// Route halaman berita
Route::get('/berita', [FrontendController::class, 'berita'])->name('berita');

// Route detail berita
Route::get('/berita/{id}', [FrontendController::class, 'beritaDetail'])->name('berita.detail');

// Route halaman galeri
Route::get('/galeri', [FrontendController::class, 'galeri'])->name('galeri');

// Route halaman profil
Route::get('/profil', [FrontendController::class, 'profil'])->name('profil');

// Route halaman kontak
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

// Route untuk menyimpan pesan kontak (POST)
Route::post('/kontak', [FrontendController::class, 'kontakStore'])->name('kontak.post');

// Route halaman layanan
Route::get('/layanan', [FrontendController::class, 'layanan'])->name('layanan');

// Route halaman OSIS
Route::get('/osis', [FrontendController::class, 'osis'])->name('osis');

// Route halaman Kesiswaan
Route::get('/kesiswaan', [FrontendController::class, 'kesiswaan'])->name('kesiswaan');

// Route halaman Ekstrakurikuler
Route::get('/ekstrakurikuler', [FrontendController::class, 'ekstrakurikuler'])->name('ekstrakurikuler');

/**
 * ============================================================
 * ROUTES UNTUK AUTHENTICATION
 * ============================================================
 */

Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

/**
 * ============================================================
 * ROUTES PPDB
 * ============================================================
 */

Route::get('/ppdb', [PpdbController::class, 'showForm'])->name('ppdb.form');
Route::post('/ppdb', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/ppdb/success', [PpdbController::class, 'success'])->name('ppdb.success');

/**
 * ============================================================
 * ROUTES ADMIN
 * ============================================================
 */

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
    Route::get('/ppdb/{ppdb}', [PpdbController::class, 'show'])->name('ppdb.show');
    Route::post('/ppdb/{ppdb}/approve', [PpdbController::class, 'approve'])->name('ppdb.approve');
    Route::post('/ppdb/{ppdb}/reject', [PpdbController::class, 'reject'])->name('ppdb.reject');
    Route::delete('/ppdb/{ppdb}', [PpdbController::class, 'destroy'])->name('ppdb.destroy');
    
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('mapel', MapelController::class);
Route::resource('jadwal', AdminJadwalController::class);
    Route::get('jadwal/ipa', [AdminJadwalController::class, 'ipa'])->name('jadwal.ipa');
    Route::get('jadwal/ips', [AdminJadwalController::class, 'ips'])->name('jadwal.ips');
    Route::resource('nilai', AdminNilaiController::class);
    Route::resource('pengumuman', PengumumanController::class);
    Route::resource('users', UserController::class);
    
    Route::post('users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::post('users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');
    
    Route::get('materi/{materi}/download', [AdminMateriController::class, 'download'])->name('materi.download');
    Route::resource('materi', AdminMateriController::class);
    
    Route::resource('absensi', AbsensiController::class);
    Route::resource('absensi_guru', AbsensiGuruController::class);
    Route::resource('galeri', GaleriController::class);
    
    Route::get('/siswa/orang-tua', [SiswaOrangTuaController::class, 'index'])->name('siswa.orang_tua.index');
    
    // Routes OSIS
    Route::resource('osis', OsisController::class);
    
    // Routes MPK
    Route::resource('mpk', MpkController::class);
    
    // Routes Layanan
    Route::resource('layanan', LayananController::class);
    
    // Routes Ekstrakurikuler
    Route::resource('ekstrakurikuler', AdminEkstrakurikulerController::class);
    
    // Routes Prestasi
    Route::resource('prestasi', PrestasiController::class);
    
    // Routes Struktur Organisasi
    Route::resource('struktur_organisasi', StrukturOrganisasiController::class);
    
    // Routes Fasilitas
    Route::resource('fasilitas', FasilitasController::class);
    
    // Routes Kontak
    Route::resource('kontak', KontakController::class)->only(['index', 'show', 'destroy']);
    
    // Routes untuk menghubungkan user dengan siswa
    Route::get('/siswa/hubungkan', [SiswaController::class, 'hubungkanUser'])->name('siswa.hubungkan');
    Route::post('/siswa/hubungkan', [SiswaController::class, 'simpanHubungan'])->name('siswa.hubungkan.simpan');
});

/**
 * ============================================================
 * ROUTES GURU
 * ============================================================
 */

Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru'])->group(function () {
    
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    
    // Routes OSIS - Hanya melihat data
    Route::get('/osis', [GuruOsisController::class, 'index'])->name('osis.index');
    
    Route::resource('galeri', GuruGaleriController::class);
    Route::resource('nilai', GuruNilaiController::class);
    Route::resource('siswa', GuruSiswaController::class);
    Route::resource('absensi', GuruAbsensiController::class);
    Route::resource('absensi_guru', GuruAbsensiGuruController::class)->only(['index', 'show']);
    Route::resource('jadwal', GuruJadwalController::class);
    
    Route::get('materi/{materi}/download', [GuruMateriController::class, 'download'])->name('materi.download');
    Route::resource('materi', GuruMateriController::class);
    
    Route::resource('pengumuman', GuruPengumumanController::class);
    Route::resource('layanan', GuruLayananController::class);
    
    // Routes Ekstrakurikuler
    Route::resource('ekstrakurikuler', GuruEkstrakurikulerController::class);
    
    // Routes Prestasi
    Route::resource('prestasi', GuruPrestasiController::class);
    
    // Routes Struktur Organisasi - Hanya melihat data
    Route::get('/struktur_organisasi', [GuruStrukturOrganisasiController::class, 'index'])->name('struktur_organisasi.index');
    Route::get('/struktur_organisasi/{struktur_organisasi}', [GuruStrukturOrganisasiController::class, 'show'])->name('struktur_organisasi.show');
    
    // Routes Fasilitas - Hanya melihat data
    Route::get('/fasilitas', [GuruFasilitasController::class, 'index'])->name('fasilitas.index');
    Route::get('/fasilitas/{fasilitas}', [GuruFasilitasController::class, 'show'])->name('fasilitas.show');
});

/**
 * ============================================================
 * ROUTES SISWA
 * ============================================================
 */

Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/nilai', [SiswaNilaiController::class, 'index'])->name('siswa.nilai.index');
    Route::get('/rapot', [SiswaNilaiController::class, 'rapot'])->name('siswa.rapot');
    Route::get('/nilai/{nilai}', [SiswaNilaiController::class, 'show'])->name('siswa.nilai.show');
    Route::resource('jadwal', SiswaJadwalController::class)->only(['index']);
    Route::resource('absensi', SiswaAbsensiController::class)->only(['index', 'show']);
    
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    
    Route::get('materi/{materi}/download', [SiswaMateriController::class, 'download'])->name('materi.download');
    Route::resource('materi', SiswaMateriController::class)->only(['index']);
});
