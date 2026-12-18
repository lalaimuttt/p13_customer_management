# Panduan Dosen dan Kunci – Praktikum 13

## 1. Tujuan paket
Aplikasi ini merupakan baseline rentan untuk pembelajaran remediasi keamanan. Enam area yang sengaja dibuat lemah:
1. SQL Injection pada login dan pencarian.
2. Broken Access Control pada akses record dan perubahan.
3. Weak Authentication melalui password plaintext dan sesi yang belum diperkuat.
4. Sensitive Data Exposure melalui respons API yang mengembalikan seluruh kolom.
5. Excessive Database Privileges melalui penggunaan akun `root`.
6. Missing Audit Logging karena perubahan aplikasi tidak menulis catatan audit.

## 2. Pemetaan lokasi dan kunci perbaikan

| Kerentanan | Lokasi | Arah perbaikan |
|---|---|---|
| SQL Injection | `login.php`, `customers.php` | Prepared statements dan parameter binding |
| Broken Access Control | `customer_detail.php`, `customer_save.php` | Otorisasi server-side, role/record-level checks |
| Weak Authentication | `login.php`, `users` | `password_hash`, `password_verify`, session regeneration, throttling |
| Sensitive Data Exposure | `api/customers.php`, detail | Select kolom eksplisit, data minimization, authorization |
| Excessive DB Privileges | `config/database.php` | Akun khusus aplikasi dengan hak minimum |
| Missing Audit Logging | `customer_save.php`, `audit_logs` | Audit event dengan prepared statement dan kontrol akses log |

## 3. Catatan penting untuk dosen
- Kerentanan dibuat untuk lingkungan lokal dan data sintetis saja.
- Jangan meminta mahasiswa menguji sistem di luar aplikasi lab.
- SQL Injection dibahas sebagai kelemahan konstruksi query dan diperbaiki dengan prepared statements; tidak perlu mengajarkan eksploitasi lanjutan.
- Untuk Broken Access Control, tetapkan kebijakan peran yang eksplisit sebelum penilaian. Contoh: admin boleh melihat/mengubah semua record; staff hanya boleh melihat data yang ditugaskan dan tidak boleh mengubah data.
- Untuk Weak Authentication, gunakan hash password baru saat mahasiswa memperbaiki skema. Jangan menyimpan plaintext sebagai fallback.
- Untuk database least privilege, hak SQL harus disesuaikan dengan fitur aplikasi. Jika aplikasi tidak melakukan DELETE, jangan berikan hak DELETE.
- Audit log harus mencatat peristiwa penting tetapi tidak boleh menyimpan password, token, atau rahasia.
- Nilai keberhasilan berdasarkan bukti verifikasi, bukan hanya perubahan source code.

## 4. Rubrik penilaian yang disarankan (100 poin)

| Komponen | Bobot |
|---|---:|
| Identifikasi dan analisis enam kerentanan | 20 |
| Ketepatan implementasi perbaikan | 35 |
| Pengujian ulang dan bukti keberhasilan | 25 |
| Pemetaan ke prinsip keamanan informasi | 10 |
| Kualitas laporan dan dokumentasi | 10 |
| **Total** | **100** |

## 5. Batasan cakupan
Paket awal ini adalah baseline pembelajaran, bukan aplikasi produksi dan bukan audit keamanan menyeluruh. Dosen dapat menambah skenario setelah mahasiswa menguasai enam area utama.
