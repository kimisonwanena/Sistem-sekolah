<?php
// Mendefinisikan namespace untuk mail class ini (folder Mail)
namespace App\Mail;

// Mengimpor model PpdbRegistration untuk data yang akan dikirim
use App\Models\PpdbRegistration;
// Mengimpor trait Queueable untuk queue job
use Illuminate\Bus\Queueable;
// Mengimpor base Mailable dari Laravel
use Illuminate\Mail\Mailable;
// Mengimpor Content untuk mendefinisikan konten email
use Illuminate\Mail\Mailables\Content;
// Mengimpor Envelope untuk mendefinisikan header email
use Illuminate\Mail\Mailables\Envelope;
// Mengimpor trait SerializesModels untuk serialisasi model
use Illuminate\Queue\SerializesModels;

/**
 * PpdbApproved - Mailable untuk email notifikasi penerimaan PPDB
 * Email ini dikirim ke calon siswa yang pendaftarannya diterima
 * Berisi informasi akun login dan informasi penerimaan
 */
class PpdbApproved extends Mailable
{
    // Menggunakan trait Queueable (untuk antrian email) dan SerializesModels
    use Queueable, SerializesModels;

    // Property public untuk menyimpan data ppdb (bisa diakses di view)
    public $ppdb;
    // Property public untuk menyimpan password (bisa diakses di view)
    public $password;

    /**
     * Membuat instance baru dari message
     * Menginisialisasi data yang akan dikirim ke view email
     * 
     * @param PpdbRegistration $ppdb - Data pendaftaran PPDB
     * @param string $password - Password akun siswa
     */
    public function __construct(PpdbRegistration $ppdb, string $password)
    {
        // Simpan data ppdb ke property
        $this->ppdb = $ppdb;
        // Simpan password ke property
        $this->password = $password;
    }

    /**
     * Mendapatkan envelope (header) email
     * Mendefinisikan subject/subjek email
     * 
     * @return Envelope - Objek envelope dengan subject email
     */
    public function envelope(): Envelope
    {
        // Mengembalikan envelope dengan subject email
        return new Envelope(
            // Subject email yang akan ditampilkan di inbox
'Selamat! Pendaftaran PPDB Anda Diterima - SMPN_GOYAGE'
        );
    }

    /**
     * Mendefinisikan konten email
     * Menentukan view mana yang akan digunakan untuk rendering email
     * 
     * @return Content - Objek content dengan view email
     */
    public function content(): Content
    {
        // Mengembalikan content dengan view yang digunakan
        return new Content(
            // View untuk rendering email (ada di resources/views/emails/ppdb-approved.blade.php)
            view: 'emails.ppdb-approved',
        );
    }
}
