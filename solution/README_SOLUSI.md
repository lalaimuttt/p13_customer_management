# Catatan Solusi (untuk dosen / bahan modul)

Folder ini berisi arahan implementasi aman. Terapkan solusi pada salinan kerja aplikasi, bukan pada baseline rentan.

## 1. SQL Injection
- Gunakan `$conn->prepare(...)`, `bind_param(...)`, `execute()`.
- Jangan interpolasi input ke SQL.
- Pada pencarian gunakan `LIKE ?` dengan nilai pola yang diikat sebagai parameter.

## 2. Broken Access Control
- Buat fungsi otorisasi server-side dan panggil pada setiap endpoint.
- Contoh kebijakan: admin boleh semua; staff hanya membaca record yang ditugaskan.
- Jangan mengandalkan tombol tersembunyi atau validasi JavaScript.

## 3. Weak Authentication
- Migrasikan kolom `password` ke `password_hash`.
- Gunakan `password_hash()` dan `password_verify()`.
- Regenerasi ID sesi setelah autentikasi.
- Terapkan pembatasan percobaan login dan pesan error generik.

## 4. Sensitive Data Exposure
- Hindari `SELECT *` pada API.
- Gunakan allowlist atribut sesuai kebutuhan endpoint.
- Otorisasi sebelum mengembalikan detail pelanggan.
- Jangan pernah mengembalikan password atau hash password.

## 5. Excessive Database Privileges
- Buat user khusus aplikasi.
- Berikan hanya SELECT/INSERT/UPDATE yang diperlukan.
- Simpan kredensial lokal dan jangan commit ke repositori publik.
- Jangan gunakan akun root pada aplikasi.

## 6. Missing Audit Logging
- Buat helper untuk menulis audit event.
- Catat actor, action, target, timestamp, outcome.
- Gunakan prepared statement.
- Jangan catat password/token.
- Lindungi tabel log dari perubahan oleh akun aplikasi biasa jika desain memungkinkan.
