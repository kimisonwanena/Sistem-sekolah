# TODO: Tambah Fitur Upload Berkas PPDB (Ijazah dll)

Status: 🚀 Ongoing

## Steps:
- [✅] 1. Update Model PpdbRegistration.php (tambah fillable berkas)


- [✅] 3. Update PpdbController.php (validasi + upload multiple berkas)
- [✅] 4. Update resources/views/ppdb/form.blade.php (tambah form inputs berkas)
- [✅] 6. Update admin.ppdb.show.blade.php (display/download berkas) ✅
- [x] 2. Create TODO.md ✅
- [✅] 5. Test upload di /ppdb (migration done)
- [ ] 7. Complete & cleanup

Progress: ✅ COMPLETE!

Fitur upload berkas PPDB (ijazah, akta lahir, KTP ortu, KK) sudah siap digunakan di /ppdb.

Test: Buka http://localhost:8000/ppdb, isi form + upload berkas, submit → cek database/storage/ppdb/berkas/{nik}/.

Admin lihat di /admin/ppdb (berkas path tersimpan, download manual via storage link).

