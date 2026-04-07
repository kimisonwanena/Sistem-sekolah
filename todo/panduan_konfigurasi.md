# PANDUAN KONFIGURASI EMAIL & WHATSAPP NOTIFIKASI

Dokumen ini berisi panduan lengkap untuk mengaktifkan notifikasi email dan WhatsApp pada formulir kontak website SMPN KUTIME.

---

## 📧 BAGIAN 1: KONFIGURASI EMAIL (GMAIL)

### Langkah 1: Aktifkan Verifikasi 2 Langkah di Gmail

1. Buka browser dan login ke akun Gmail Anda: **Kimisosonwanena@gmail.com**
2. Buka https://myaccount.google.com/security
3. Cari opsi **"Verifikasi 2 Langkah"** (2-Step Verification)
4. Klik **"Mulai"** dan ikuti langkah-langkah untuk mengaktifkannya
5. Anda akan diminta memasukkan nomor telepon untuk verifikasi
6. Ikuti instruksi hingga selesai dan pastikan statusnya menjadi **"Aktif"**

### Langkah 2: Buat App Password

1. Setelah Verifikasi 2 Langkah aktif, kembali ke halaman keamanan
2. Cari opsi **"Kata Sandi Aplikasi"** (App Passwords) di bagian bawah
3. Jika tidak muncul, pastikan Verifikasi 2 Langkah sudah aktif
4. Pada dropdown "Pilih aplikasi", pilih **"Lainnya (Nama kustom)"**
5. Ketik nama: **SMPN KUTIME Website**
6. Klik **"Buat"**
7. Akan muncul 16 karakter password (format: xxxx xxxx xxxx xxxx)
8. **SIMPAN PASSWORD INI** - Contoh: `abcd efgh ijkl mnop`

### Langkah 3: Konfigurasi di File .env

Buka file `.env` di folder projekt Anda dan tambahkan:

```
# Konfigurasi Gmail SMTP
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=Kimisosonwanena@gmail.com
MAIL_PASSWORD=abcd_efgh_ijkl_mnop  <-- GANTI DENGAN APP PASSWORD ANDA
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=Kimisosonwanena@gmail.com
MAIL_FROM_NAME="SMPN KUTIME"
```

---

## 💬 BAGIAN 2: KONFIGURASI WHATSAPP (WABLAS)

### Langkah 1: Daftar Wablas

1. Buka website: https://wablas.com
2. Klik **"Daftar Gratis"** atau **"Login"**
3. Daftar menggunakan nomor WhatsApp: **082277624798**
4. Verifikasi nomor HP Anda melalui WhatsApp
5. Setelah login, Anda akan masuk ke dashboard

### Langkah 2: Ambil API Token

1. Di dashboard Wablas, cari menu **"Pengaturan"** atau **"Settings"**
2. Cari bagian **"API Token"** atau **"Token API"**
3. Copy token yang ditampilkan (biasanya berupa string panjang)
4. **SIMPAN TOKEN INI**

### Langkah 3: Konfigurasi di File .env

Tambahkan konfigurasi WhatsApp di file `.env`:

```
# Konfigurasi WhatsApp Wablas
WHATSAPP_PROVIDER=wablas
WABLAS_TOKEN=v2_XyZ123AbC...  <-- GANTI DENGAN TOKEN ANDA
WABLAS_URL=https://solo.wablas.com
```

---

## ✅ BAGIAN 3: VERIFIKASI KONFIGURASI

### Restart Server

Setelah mengubah file `.env`, restart server Laravel:
- Jika menggunakan XAMPP, restart Apache
- Jika menggunakan php artisan serve, matikan dan jalankan ulang

### Uji Coba

1. Buka halaman kontak website
2. Isi formulir dengan data test
3. Klik "Kirim Pesan"
4. Cek email dan WhatsApp

---

## 📝 RINGKASAN

| Yang Perlu Disiapkan | Keterangan |
|---------------------|------------|
| App Password Gmail | 16 karakter dari myaccount.google.com |
| Token Wablas | Dari dashboard wablas.com |

Silakan ikuti panduan di atas dan beritahu jika ada yang perlu bantuan!</parameter>
</create_file>
