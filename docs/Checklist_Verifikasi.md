# Checklist Verifikasi Praktikum 13

Nama kelompok:  
Tanggal:  
Versi aplikasi:  

| No. | Kerentanan / kontrol | Lokasi yang diperiksa | Kondisi sebelum perbaikan | Perbaikan | Hasil verifikasi | Status |
|---|---|---|---|---|---|---|
| 1 | SQL Injection pada login | `login.php` | Query menyisipkan input ke SQL | Prepared statement | Login tidak dapat mengubah struktur query; akun valid tetap dapat masuk | |
| 2 | SQL Injection pada pencarian | `customers.php` | Parameter `q` disisipkan ke SQL | Prepared statement | Pencarian nama/email bekerja tanpa mengubah logika query | |
| 3 | Broken Access Control pada detail | `customer_detail.php`, `includes/auth.php` | Semua pengguna login dapat meminta detail | Pemeriksaan role server-side | Staff ditolak; admin diizinkan | |
| 4 | Broken Access Control pada perubahan | `customer_save.php` | Semua pengguna login dapat mengirim perubahan | Otorisasi admin di server | Staff ditolak; admin diizinkan | |
| 5 | Weak Authentication | `login.php`, tabel `users` | Password teks biasa, session belum diregenerasi | `password_hash`, `password_verify`, session regeneration | Password salah ditolak; hash tersimpan; login valid berhasil | |
| 6 | Sensitive Data Exposure | `api/customers.php` | API mengirim seluruh kolom | Allowlist kolom dan otorisasi | Atribut internal tidak muncul di respons yang tidak berhak | |
| 7 | Excessive Database Privileges | `config/database.php` | Aplikasi memakai `root` | Akun aplikasi khusus dan hak minimum | Fitur perlu tetap berjalan; hak admin global tidak tersedia | |
| 8 | Missing Audit Logging | `customer_save.php`, `includes/audit.php`, `audit_logs` | Perubahan tidak tercatat | Audit event dengan prepared statement | Perubahan berhasil menghasilkan log | |

## Ringkasan
- Jumlah skenario diuji:
- Jumlah berhasil:
- Jumlah perlu perbaikan:
- Risiko tersisa:
- Bukti terlampir:
