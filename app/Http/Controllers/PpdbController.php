<?php
// Mendefinisikan namespace untuk controller iniagar terorganisir dalam struktur aplikasi
namespace App\Http\Controllers;

// Mengimpor model PpdbRegistration untuk interaksi dengan tabel database PPDB
use App\Models\PpdbRegistration;
// Mengimpor model User untuk interaksi dengan tabel users (akun pengguna)
use App\Models\User;
// Mengimpor model Siswa untuk interaksi dengan tabel data siswa
use App\Models\Siswa;
// Mengimpor model Kelas untuk interaksi dengan tabel kelas
use App\Models\Kelas;
// Mengimpor class PpdbApproved untuk mengirim email persetujuan PPDB
use App\Mail\PpdbApproved;
// Mengimpor class PpdbRejected untuk mengirim email penolakan PPDB
use App\Mail\PpdbRejected;
// Mengimpor service WhatsApp untuk mengirim notifikasi melalui WhatsApp
use App\Services\WhatsAppService;
// Mengimpor Request untuk menangani input dari form pengguna
use Illuminate\Http\Request;
// Mengimpor Facade Hash untuk mengenkripsi password pengguna
use Illuminate\Support\Facades\Hash;
// Mengimpor Facade Mail untuk mengirim email
use Illuminate\Support\Facades\Mail;
// Mengimpor Facade Log untuk mencatat error ke file log
use Illuminate\Support\Facades\Log;
// Mengimpor Rule untuk validasi khusus pada input
use Illuminate\Validation\Rule;
// Mengimpor Storage untuk menyimpan file
use Illuminate\Support\Facades\Storage;

/**
 * PpdbController - Controller untuk mengelola PPDB (Penerimaan Peserta Didik Baru)
 * Bertugas menangani seluruh proses pendaftaran, persetujuan, dan penolakan calon siswa baru
 * Termasuk pembuatan akun otomatis dan pengiriman notifikasi
 */
class PpdbController extends Controller
{
    /**
     * Menampilkan halaman form pendaftaran PPDB
     * Halaman ini ditampilkan kepada calon siswa yang ingin mendaftar
     * 
     * @return \Illuminate\View\View - View form pendaftaran PPDB
     */
    public function showForm()
    {
        // Menampilkan view form pendaftaran PPDB
        return view('ppdb.form');
    }

    /**
     * Menyimpan data pendaftaran PPDB ke dalam database
     * Melakukan validasi input terlebih dahulu sebelum menyimpan
     * 
     * @param Request $request - Data request yang berisi informasi dari form pendaftaran
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman sukses atau kembali dengan error validasi
     */
    public function store(Request $request)
    {
        // Validasi data input yang masuk dari form pendaftaran
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',  // Nama lengkap wajib, string, maks 255 karakter
            'nik' => 'required|string|max:20|unique:ppdb_registrations,nik',  // NIK wajib, unique di tabel ppdb
            'tempat_lahir' => 'required|string|max:100',  // Tempat lahir wajib
            'tgl_lahir' => 'required|date|before:today',  // Tanggal lahir wajib, harus sebelum hari ini
            'jk' => 'required|in:L,P',  // Jenis kelamin wajib, L (Laki-laki) atau P (Perempuan)
            'alamat' => 'required|string',  // Alamat wajib diisi
            'no_telp' => 'required|string|max:15',  // Nomor telepon wajib, maks 15 karakter
            'email' => 'required|email|unique:ppdb_registrations,email',  // Email wajib, format email, unique
            'nama_ortu' => 'required|string|max:255',  // Nama orang tua wajib
            'no_telp_ortu' => 'required|string|max:15',  // No telepon ortu wajib
            'asal_sekolah' => 'required|string|max:255',  // Asal sekolah wajib
'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',  // Foto wajib, harus image, format jpeg/png/jpg, max 2MB
            'ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // Ijazah opsional, max 5MB
            'akta_lahir' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'ktp_ortu' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', 
            'kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            
            // Data Ayah
            'nama_ayah' => 'nullable|string|max:100',
            'tahun_lahir_ayah' => 'nullable|integer|min:1950|max:2015',
            'jenjang_pendidikan_ayah' => 'nullable|string|max:50',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'pendapatan_ayah' => 'nullable|numeric|min:0',
            'nik_ayah' => 'nullable|string|max:20',
            
            // Data Ibu
            'nama_ibu' => 'nullable|string|max:100',
            'tahun_lahir_ibu' => 'nullable|integer|min:1950|max:2015',
            'jenjang_pendidikan_ibu' => 'nullable|string|max:50',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'pendapatan_ibu' => 'nullable|numeric|min:0',
            'nik_ibu' => 'nullable|string|max:20',
        ]);

        // Menambahkan status default 'pending' (menunggu persetujuan) ke data
        $validated['status'] = 'pending';

// Handle upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            // Simpan foto ke storage/app/public/siswa (sesuai dengan format profil)
            $fotoPath = $foto->storeAs('siswa', $fotoName, 'public');
            // Simpan path foto ke database
            $validated['foto'] = $fotoPath;
        }

        // Handle upload berkas pendukung - buat folder per NIK jika ada berkas
        $berkasInputs = ['ijazah', 'akta_lahir', 'ktp_ortu', 'kk'];
        $hasBerkas = false;
        foreach ($berkasInputs as $input) {
            if ($request->hasFile($input)) {
                $hasBerkas = true;
                break;
            }
        }
        
        if ($hasBerkas) {
            $nikFolder = 'ppdb/berkas/' . $validated['nik'];
            
            $berkasMap = [
                'ijazah' => 'ijazah_path',
                'akta_lahir' => 'akta_lahir_path',
                'ktp_ortu' => 'ktp_ortu_path',
                'kk' => 'kk_path'
            ];

            foreach ($berkasMap as $inputName => $dbField) {
                if ($request->hasFile($inputName)) {
                    $file = $request->file($inputName);
                    $ext = $file->getClientOriginalExtension();
                    $fileName = $validated['nik'] . '_' . $inputName . '_' . time() . '.' . $ext;
                    $filePath = $file->storeAs($nikFolder, $fileName, 'public');
                    $validated[$dbField] = $filePath;
                }
            }
        }

        // Menyimpan data ke dalam tabel ppdb_registrations
        PpdbRegistration::create($validated);

        // Redirect ke halaman sukses dengan pesan berhasil
        return redirect()->route('ppdb.success')->with('success', 'Pendaftaran berhasil! Silakan tunggu konfirmasi dari pihak sekolah.');
    }

    /**
     * Menampilkan halaman sukses setelah calon siswa berhasil melakukan pendaftaran
     * Halaman konfirmasi bahwa data telah berhasil submitted
     * 
     * @return \Illuminate\View\View - View halaman sukses
     */
    public function success()
    {
        // Menampilkan view halaman sukses
        return view('ppdb.success');
    }

    /**
     * Admin: Menampilkan daftar semua pendaftaran PPDB
     * Dilengkapi dengan fitur filter berdasarkan status (pending/approved/rejected)
     * 
     * @param Request $request - Data request untuk menangkap parameter filter status
     * @return \Illuminate\View\View - View daftar semua pendaftaran
     */
    public function index(Request $request)
    {
        // Membuat query dasar untuk mengambil semua data PPDB
        $query = PpdbRegistration::query()->orderBy('created_at', 'desc');  // Urutkan dari yang terbaru

        // Jika ada parameter status dan bukan 'all', lakukan filter berdasarkan status
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Mengambil data dengan paginasi, 10 item per halaman
        $registrations = $query->paginate(10);

        // Menampilkan view index dan mengirim data registrations ke view
        return view('admin.ppdb.index', compact('registrations'));
    }

    /**
     * Admin: Menampilkan halaman detail pendaftaran PPDB
     * Melihat informasi lengkap seorang calon siswa
     * 
     * @param PpdbRegistration $ppdb - Objek pendaftaran yang akan ditampilkan detailnya
     * @return \Illuminate\View\View - View detail pendaftaran
     */
    public function show(PpdbRegistration $ppdb)
    {
        // Menampilkan view detail dan mengirim data ppdb ke view
        return view('admin.ppdb.show', compact('ppdb'));
    }

    /**
     * Admin: MenyetujuI pendaftaran PPDB dan membuat akun siswa secara otomatis
     * Proses ini akan membuat user baru, data siswa di sistem, dan mengirim notifikasi
     * 
     * @param Request $request - Data request yang berisi password dan kelas_id
     * @param PpdbRegistration $ppdb - Objek pendaftaran yang akan disetujui
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function approve(Request $request, PpdbRegistration $ppdb)
    {
        // Validasi input yang diperlukan untuk menyetujui pendaftaran
        $request->validate([
            'password' => 'required|string|min:8|confirmed',  // Password wajib, min 8 karakter, harus konfirmasi
            'kelas_id' => 'required|exists:kelas,id',  // Kelas_id wajib, harus ada di tabel kelas
            'send_email' => 'nullable|boolean',  // Opsi kirim email
            'send_whatsapp' => 'nullable|boolean',  // Opsi kirim WhatsApp
        ]);

        // Menyimpan password asli sebelum di-hash untuk dikirim ke email nanti
        $plainPassword = $request->password;

        // Cek apakah email sudah terdaftar di tabel users
        $user = User::where('email', $ppdb->email)->first();

        // Jika user belum ada, buat user baru dengan role 'siswa'
        if (!$user) {
            $user = User::create([
                'name' => $ppdb->nama_lengkap,  // Nama lengkap dari data PPDB
                'email' => $ppdb->email,  // Email dari data PPDB
                'password' => Hash::make($request->password),  // Password dienkripsi
                'role' => 'siswa',  // Set role sebagai siswa
            ]);
        }

        // Membuat data siswa baru yang terhubung dengan user
        $siswa = Siswa::create([
            'nis' => 'SISWA' . time(),  // Generate NIS otomatis dengan prefix SISWA + timestamp
            'nama' => $ppdb->nama_lengkap,  // Nama lengkap siswa
            'alamat' => $ppdb->alamat,  // Alamat siswa
            'no_telp' => $ppdb->no_telp,  // Nomor telepon siswa
            'tempat_lahir' => $ppdb->tempat_lahir,  // Tempat lahir siswa
            'tgl_lahir' => $ppdb->tgl_lahir,  // Tanggal lahir siswa
            'jk' => $ppdb->jk,  // Jenis kelamin siswa
            'user_id' => $user->id,  // ID user yang terkait
            'kelas_id' => $request->kelas_id,  // ID kelas tempat siswa belajar
            'foto' => $ppdb->foto,  // Foto dari data PPDB
            
            // Data Ayah dari PPDB
            'nama_ayah' => $ppdb->nama_ayah,
            'nik_ayah' => $ppdb->nik_ayah,
            'tahun_lahir_ayah' => $ppdb->tahun_lahir_ayah,
            'jenjang_pendidikan_ayah' => $ppdb->jenjang_pendidikan_ayah,
            'pekerjaan_ayah' => $ppdb->pekerjaan_ayah,
            'pendapatan_ayah' => $ppdb->pendapatan_ayah,
            
            // Data Ibu dari PPDB
            'nama_ibu' => $ppdb->nama_ibu,
            'nik_ibu' => $ppdb->nik_ibu,
            'tahun_lahir_ibu' => $ppdb->tahun_lahir_ibu,
            'jenjang_pendidikan_ibu' => $ppdb->jenjang_pendidikan_ibu,
            'pekerjaan_ibu' => $ppdb->pekerjaan_ibu,
            'pendapatan_ibu' => $ppdb->pendapatan_ibu,
        ]);

        // Mengupdate status PPDB menjadi approved (disetujui)
        $ppdb->update([
            'status' => 'approved',  // Set status menjadi disetujui
            'user_id' => $user->id,  // Simpan ID user yang terkait
            'siswa_id' => $siswa->id,  // Simpan ID siswa baru
            'catatan' => 'Diterima pada ' . now()->format('d-m-Y'),  // Catatan tanggal penerimaan
        ]);

        // Mengambil opsi pengiriman notifikasi dari request
        $sendEmail = $request->boolean('send_email', true);  // Default true
        $sendWhatsapp = $request->boolean('send_whatsapp', true);  // Default true

        // Mengirim notifikasi via Email jika dipilih
        if ($sendEmail) {
            try {
                // Mengirim email approval menggunakan Mailable PpdbApproved
                Mail::to($ppdb->email)->send(new PpdbApproved($ppdb, $plainPassword));
            } catch (\Exception $e) {
                // Mencatat error jika email gagal dikirim
                Log::error('Gagal mengirim email approval: ' . $e->getMessage());
            }
        }

        // Mengirim notifikasi via WhatsApp jika dipilih dan nomor orang tua ada
        if ($sendWhatsapp && $ppdb->no_telp_ortu) {
            try {
                // Mengirim notifikasi WhatsApp approval
                $whatsapp = new WhatsAppService();
                $whatsapp->sendApprovalNotification($ppdb, $plainPassword);
            } catch (\Exception $e) {
                // Mencatat error jika WhatsApp gagal dikirim
                Log::error('Gagal mengirim notifikasi WhatsApp approval: ' . $e->getMessage());
            }
        }

        // Redirect ke halaman daftar PPDB dengan pesan sukses
        return redirect()->route('admin.ppdb.index')->with('success', 'Pendaftaran disetujui dan akun siswa telah dibuat! Notifikasi telah dikirim.');
    }

    /**
     * Admin: Menolak pendaftaran PPDB
     * Mengubah status dan mengirim notifikasi penolakan ke calon siswa
     * 
     * @param Request $request - Data request yang berisi catatan penolakan
     * @param PpdbRegistration $ppdb - Objek pendaftaran yang akan ditolak
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function reject(Request $request, PpdbRegistration $ppdb)
    {
        // Validasi input untuk penolakan
        $request->validate([
            'catatan' => 'required|string',  // Catatan wajib diisi
            'send_email' => 'nullable|boolean',  // Opsi kirim email
            'send_whatsapp' => 'nullable|boolean',  // Opsi kirim WhatsApp
        ]);

        // Mengupdate status PPDB menjadi rejected (ditolak)
        $ppdb->update([
            'status' => 'rejected',  // Set status menjadi ditolak
            'catatan' => 'Ditolak: ' . $request->catatan,  // Catatan alasan penolakan
        ]);

        // Mengambil opsi pengiriman notifikasi dari request
        $sendEmail = $request->boolean('send_email', true);  // Default true
        $sendWhatsapp = $request->boolean('send_whatsapp', true);  // Default true

        // Mengirim notifikasi via Email jika dipilih
        if ($sendEmail) {
            try {
                // Mengirim email penolakan menggunakan Mailable PpdbRejected
                Mail::to($ppdb->email)->send(new PpdbRejected($ppdb));
            } catch (\Exception $e) {
                // Mencatat error jika email gagal dikirim
                Log::error('Gagal mengirim email penolakan: ' . $e->getMessage());
            }
        }

        // Mengirim notifikasi via WhatsApp jika dipilih dan nomor orang tua ada
        if ($sendWhatsapp && $ppdb->no_telp_ortu) {
            try {
                // Mengirim notifikasi WhatsApp penolakan
                $whatsapp = new WhatsAppService();
                $whatsapp->sendRejectionNotification($ppdb);
            } catch (\Exception $e) {
                // Mencatat error jika WhatsApp gagal dikirim
                Log::error('Gagal mengirim notifikasi WhatsApp penolakan: ' . $e->getMessage());
            }
        }

        // Redirect ke halaman daftar PPDB dengan pesan sukses
        return redirect()->route('admin.ppdb.index')->with('success', 'Pendaftaran ditolak. Notifikasi telah dikirim.');
    }

    /**
     * Admin: Menghapus data pendaftaran PPDB dari database
     * 
     * @param PpdbRegistration $ppdb - Objek pendaftaran yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse - Redirect ke halaman daftar dengan pesan sukses
     */
    public function destroy(PpdbRegistration $ppdb)
    {
        // Hapus berkas terkait jika ada
        $fields = ['foto', 'ijazah_path', 'akta_lahir_path', 'ktp_ortu_path', 'kk_path'];
        foreach ($fields as $field) {
            if ($ppdb->$field) {
                Storage::disk('public')->delete($ppdb->$field);
            }
        }

        // Menghapus data pendaftaran dari database
        $ppdb->delete();

        // Redirect ke halaman daftar PPDB dengan pesan sukses
        return redirect()->route('admin.ppdb.index')->with('success', 'Data pendaftaran dan berkas dihapus.');
    }
}
