<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Osis;
use App\Models\Mpk;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactNotification;
use App\Services\WhatsAppService;
use App\Models\Fasilitas;
use App\Models\Prestasi;
use App\Models\Kontak;

class FrontendController extends Controller
{
    public function beranda()
    {
        $pengumumans = Pengumuman::where('status', 'published')
            ->orderBy('tgl_post', 'desc')
            ->limit(6)
            ->get()
            ->map(function ($p) {
                $p->image_url = $p->file_path ? asset('storage/' . $p->file_path) : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop';
                return $p;
            });
        
        $jumlahSiswa = Siswa::count();
        $jumlahGuru = Guru::count();
        $jumlahKelas = Kelas::count();
        $jumlahMapel = Mapel::count();
        $prestasiCount = Prestasi::count();
        
        $gurus = Guru::orderBy('nama', 'asc')
            ->limit(8)
            ->get();
        
        $layanans = Layanan::where('status', true)->latest()->limit(6)->get();
        $ekstrakurikulers = Ekstrakurikuler::where('status', true)->latest()->limit(6)->get();
        $osis = Osis::where('status', 'aktif')->orderBy('kategori')->orderBy('urutan')->limit(8)->get();
        $galeris = Galeri::latest()->limit(12)->get();

        $fasilitas = Fasilitas::where('status', true)->latest()->limit(8)->get();
        
        return view('frontend.beranda', compact(
            'pengumumans', 'jumlahSiswa', 'jumlahGuru', 'jumlahKelas', 'jumlahMapel', 'prestasiCount',
            'gurus', 'layanans', 'fasilitas', 'galeris', 'ekstrakurikulers', 'osis'
        ));    
    }

    public function berita()
    {
        $pengumumans = Pengumuman::where('status', 'published')
            ->orderBy('tgl_post', 'desc')
            ->paginate(9);
            
        return view('frontend.berita', compact('pengumumans'));
    }

    public function beritaDetail($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        
        return view('frontend.berita_detail', compact('pengumuman'));
    }

    public function galeri()
    {
        $galeris = Galeri::latest()->get();
        
        return view('frontend.galeri', compact('galeris'));
    }

    public function profil()
    {
        return view('frontend.profil');
    }

    public function kontak()
    {
        return view('frontend.kontak');
    }

    public function kontakStore(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        // Save to database
        Kontak::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'subjek' => $validated['subjek'],
            'pesan' => $validated['pesan'],
        ]);

        $emailSekolah = 'Kimisosonwanena@gmail.com';
        $whatsappSekolah = '082277624798';

        $emailSent = false;
        $whatsappSent = false;

        try {
            Mail::to($emailSekolah)->send(new ContactNotification($validated));
            $emailSent = true;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Contact email error: ' . $e->getMessage());
        }
        
        try {
            $whatsapp = new WhatsAppService();
            $whatsappMessage = "📬 *Pesan Baru dari Website SMPN KUTIME*

👤 *Nama:* " . $validated['nama'] . "
📧 *Email:* " . $validated['email'] . "
📱 *Telepon:* " . $validated['telepon'] . "
📝 *Subjek:* " . $validated['subjek'] . "

💬 *Pesan:*
" . $validated['pesan'] . "

---
Dikirim pada: " . date('d/m/Y H:i:s');
            
            $whatsappSent = $whatsapp->sendMessage($whatsappSekolah, $whatsappMessage);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Contact WhatsApp error: ' . $e->getMessage());
        }

        if ($emailSent || $whatsappSent) {
            return redirect()->route('kontak')->with('success', 'Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
        } else {
            return redirect()->route('kontak')->with('success', 'Terima kasih! Pesan Anda telah tersimpan. Kami akan menghubungi Anda segera.');
        }
    }

    public function layanan()
    {
        $layanans = Layanan::where('status', true)->latest()->get();
        
        $digital = $layanans->where('kategori', 'digital');
        $siswa = $layanans->where('kategori', 'siswa');
$ekstrakurikuler = $layanans->where('kategori', 'ekstrakurikuler');
        
        return view('frontend.layanan', compact('layanans', 'digital', 'siswa', 'ekstrakurikuler'));
    }

    public function osis()
    {
        $osis = Osis::where('status', 'aktif')
            ->orderBy('kategori')
            ->orderBy('urutan')
            ->get();
        
        $mpk = Mpk::where('status', 'aktif')
            ->orderBy('urutan')
            ->get();
        
        $pengurusInti = $osis->where('kategori', 'pengurus');
        $seksi = $osis->where('kategori', 'seksi');
        
        return view('frontend.osis', compact('osis', 'mpk', 'pengurusInti', 'seksi'));
    }

    public function kesiswaan()
    {
        $osis = Osis::where('status', 'aktif')
            ->orderBy('kategori')
            ->orderBy('urutan')
            ->get();
        
        $mpk = Mpk::where('status', 'aktif')
            ->orderBy('urutan')
            ->get();
        
        $jumlahSiswa = Siswa::count();
        
$pengurusInti = $osis->where('kategori', 'pengurus');
        $seksi = $osis->where('kategori', 'seksi');
        
        return view('frontend.kesiswaan', compact('osis', 'mpk', 'jumlahSiswa', 'pengurusInti', 'seksi'));
    }

    public function ekstrakurikuler()
    {
        $ekstrakurikulers = Ekstrakurikuler::where('status', true)->latest()->get();
        
        $olahraga = $ekstrakurikulers->where('kategori', 'olahraga');
$seniMusik = $ekstrakurikulers->where('kategori', 'seni_musik');
        $seniRupa = $ekstrakurikulers->where('kategori', 'seni_rupa');
        
        return view('frontend.ekstrakurikuler', compact('ekstrakurikulers', 'olahraga', 'seniMusik', 'seniRupa'));
    }
}

