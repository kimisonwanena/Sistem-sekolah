<?php
// Mendefinisikan namespace untuk service ini (folder Services)
namespace App\Services;

// Mengimpor model PpdbRegistration untuk notifikasi PPDB
use App\Models\PpdbRegistration;
// Mengimpor Facade Http untuk request HTTP
use Illuminate\Support\Facades\Http;
// Mengimpor Facade Log untuk mencatat log
use Illuminate\Support\Facades\Log;

/**
 * WhatsAppService - Service untuk mengirim notifikasi melalui WhatsApp
 * Mendukung berbagai provider WhatsApp API:
 * - wa.business (WhatsApp Business API)
 * - twilio
 * - wablas
 * 
 * Konfigurasi provider dilakukan di file .env
 */
class WhatsAppService
{
    /**
     * Mengirim pesan WhatsApp
     * Memilih provider berdasarkan konfigurasi di .env
     * 
     * @param string $phoneNumber - Nomor telepon penerima
     * @param string $message - Isi pesan yang akan dikirim
     * @return bool - True jika berhasil, False jika gagal
     */
    public function sendMessage(string $phoneNumber, string $message): bool
    {
        // Mengambil provider dari konfigurasi, default ke wablas
        $provider = config('services.whatsapp.provider', 'wablas');
        
        try {
            // Memilih provider berdasarkan konfigurasi
            switch ($provider) {
                case 'twilio':
                    // Kirim via Twilio
                    return $this->sendViaTwilio($phoneNumber, $message);
                case 'wablas':
                    // Kirim via Wablas
                    return $this->sendViaWablas($phoneNumber, $message);
                case 'wa_business':
                    // Kirim via WhatsApp Business API
                    return $this->sendViaWaBusiness($phoneNumber, $message);
                default:
                    // Provider tidak dikonfigurasi
                    Log::warning('WhatsApp provider not configured, message not sent');
                    return false;
            }
        } catch (\Exception $e) {
            // Tangkap error dan catat ke log
            Log::error('WhatsApp send failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mengirim pesan via Wablas API
     * 
     * @param string $phone - Nomor telepon penerima (sudah diformat)
     * @param string $message - Isi pesan
     * @return bool - True jika berhasil, False jika gagal
     */
    private function sendViaWablas(string $phone, string $message): bool
    {
        // Ambil token dan URL dari konfigurasi
        $token = config('services.whatsapp.wablas_token');
        $url = config('services.whatsapp.wablas_url', 'https://solo.wablas.com');
        
        // Cek apakah token ada
        if (!$token) {
            Log::warning('Wablas token not configured');
            return false;
        }

        // Format nomor telepon
        $phone = $this->formatPhoneNumber($phone);

        // Kirim request HTTP ke API Wablas
        $response = Http::withHeaders([
            'Authorization' => $token,
            'Content-Type' => 'application/json',
        ])->post($url . '/api/v2/send-message', [
            'phone' => $phone,
            'message' => $message,
        ]);

        // Returns true jika respons berhasil
        return $response->successful();
    }

    /**
     * Mengirim pesan via Twilio API
     * 
     * @param string $phone - Nomor telepon penerima (sudah diformat)
     * @param string $message - Isi pesan
     * @return bool - True jika berhasil, False jika gagal
     */
    private function sendViaTwilio(string $phone, string $message): bool
    {
        // Ambil konfigurasi Twilio
        $sid = config('services.whatsapp.twilio_sid');
        $token = config('services.whatsapp.twilio_token');
        $from = config('services.whatsapp.twilio_from');

        // Cek apakah konfigurasi lengkap
        if (!$sid || !$token || !$from) {
            Log::warning('Twilio credentials not configured');
            return false;
        }

        // Format nomor telepon
        $phone = $this->formatPhoneNumber($phone);

        // Kirim request HTTP ke API Twilio
        $response = Http::withBasicAuth($sid, $token)
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => 'whatsapp:' . $from,
                'To' => 'whatsapp:' . $phone,
                'Body' => $message,
            ]);

        // Returns true jika respons berhasil
        return $response->successful();
    }

    /**
     * Mengirim pesan via WhatsApp Business API (Direct)
     * 
     * @param string $phone - Nomor telepon penerima (sudah diformat)
     * @param string $message - Isi pesan
     * @return bool - True jika berhasil, False jika gagal
     */
    private function sendViaWaBusiness(string $phone, string $message): bool
    {
        // Ambil konfigurasi WhatsApp Business
        $token = config('services.whatsapp.wa_business_token');
        $phoneId = config('services.whatsapp.wa_business_phone_id');

        // Cek apakah konfigurasi lengkap
        if (!$token || !$phoneId) {
            Log::warning('WhatsApp Business credentials not configured');
            return false;
        }

        // Format nomor telepon
        $phone = $this->formatPhoneNumber($phone);

        // Kirim request HTTP ke Graph API Facebook
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json',
        ])->post("https://graph.facebook.com/v18.0/{$phoneId}/messages", [
            'messaging_product' => 'whatsapp',
            'to' => $phone,
            'type' => 'text',
            'text' => ['body' => $message],
        ]);

        // Returns true jika respons berhasil
        return $response->successful();
    }

    /**
     * Format nomor telepon ke format internasional (Indonesia)
     * Menghapus karakter non-angka dan menambahkan kode negara
     * 
     * @param string $phone - Nomor telepon yang akan diformat
     * @return string - Nomor telepon dalam format internasional
     */
    private function formatPhoneNumber(string $phone): string
    {
        // Hapus semua karakter non-angka
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Jika dimulai dengan 0, ganti dengan 62 (Indonesia)
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        // Jika tidak dimulai dengan kode negara, tambahkan 62
        if (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        // Tambahkan suffix untuk WhatsApp
        return $phone . '@c.us';
    }

    /**
     * Mengirim notifikasi persetujuan PPDB ke orang tua
     * Dipanggil saat admin menyetujui pendaftaran siswa baru
     * 
     * @param PpdbRegistration $ppdb - Data pendaftaran PPDB
     * @param string $password - Password akun siswa
     * @return bool - True jika berhasil, False jika gagal
     */
    public function sendApprovalNotification(PpdbRegistration $ppdb, string $password): bool
    {
        // Buat pesan notifikasi persetujuan
        $message = "Halo Orang Tua/Wali dari *{$ppdb->nama_lengkap}*,

Selamat! Pendaftaran PPDB SMPN KUTIME telah *DITERIMA*.

📋 *Informasi Akun:*
- Email: {$ppdb->email}
- Password: {$password}

Silakan login melalui: " . route('login') . "

Jika ada pertanyaan, silakan hubungi pihak sekolah.

Terima kasih,
SMPN KUTIME";

        // Kirim pesan ke nomor orang tua
        return $this->sendMessage($ppdb->no_telp_ortu, $message);
    }

    /**
     * Mengirim notifikasi penolakan PPDB ke orang tua
     * Dipanggil saat admin menolak pendaftaran siswa baru
     * 
     * @param PpdbRegistration $ppdb - Data pendaftaran PPDB
     * @return bool - True jika berhasil, False jika gagal
     */
    public function sendRejectionNotification(PpdbRegistration $ppdb): bool
    {
        // Buat pesan notifikasi penolakan
        $message = "Halo Orang Tua/Wali dari *{$ppdb->nama_lengkap}*,

Mohon maaf, pendaftaran PPDB SMPN KUTIME telah *DITOLAK*.

📝 *Alasan:*
{$ppdb->catatan}

Untuk informasi lebih lanjut, silakan hubungi pihak sekolah.

Terima kasih,
SMPN KUTIME";

        // Kirim pesan ke nomor orang tua
        return $this->sendMessage($ppdb->no_telp_ortu, $message);
    }
}
