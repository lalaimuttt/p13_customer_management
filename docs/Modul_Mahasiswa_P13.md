# MODUL PRAKTIKUM 13
## Mengamankan Informasi dan Database pada Aplikasi Web
### Vulnerability Identification and Remediation pada Customer Management System

**Mata kuliah:** Keamanan Informasi  
**Teknologi:** PHP Native, MySQL/MariaDB, XAMPP  
**Alokasi:** 4 JP (200 menit)  
**Aplikasi:** Customer Management System (aplikasi dummy rentan)

---

## A. Tujuan Praktikum

Setelah menyelesaikan praktikum, mahasiswa mampu:

1. Menemukan lokasi kerentanan keamanan pada source code dan konfigurasi aplikasi.
2. Menjelaskan penyebab dan dampak kerentanan terhadap informasi.
3. Memperbaiki kerentanan pada aplikasi PHP dan konfigurasi database.
4. Melakukan pengujian ulang untuk membuktikan bahwa perbaikan bekerja.
5. Menghubungkan kontrol yang diterapkan dengan Confidentiality, Integrity, Availability, Authenticity, dan Accountability.

## B. Aturan Keselamatan dan Batasan

1. Aplikasi hanya boleh dijalankan pada komputer lokal menggunakan `localhost`.
2. Jangan mengunggah aplikasi rentan ke hosting, server publik, atau jaringan yang dapat diakses pihak lain.
3. Gunakan hanya data sintetis yang disediakan.
4. Jangan mencoba teknik serangan terhadap website, server, atau database lain.
5. Simpan salinan asli aplikasi sebagai **baseline**. Lakukan perbaikan pada salinan kerja.
6. Jangan menggunakan password asli atau data pribadi.
7. Setelah praktikum, hapus folder aplikasi rentan atau simpan hanya di lingkungan laboratorium yang terisolasi.

---

## C. Persiapan Lingkungan

### C.1. Menjalankan aplikasi

1. Ekstrak paket `Paket_Praktikum_13_Customer_Management_Lab.zip`.
2. Salin folder `P13_Customer_Management_Lab` ke `C:\xampp\htdocs\`.
3. Buka XAMPP Control Panel.
4. Jalankan **Apache** dan **MySQL**.
5. Buka `http://localhost/phpmyadmin`.
6. Pilih menu **Import**, kemudian impor file `sql/p13_customer_lab.sql`.
7. Buka aplikasi melalui `http://localhost/P13_Customer_Management_Lab/`.

### C.2. Akun praktikum

| Username | Password | Peran |
|---|---|---|
| admin | admin123 | admin |
| staff | staff123 | staff |

Kredensial tersebut sengaja dibuat lemah untuk kebutuhan laboratorium. Jangan menggunakannya pada aplikasi lain.

### C.3. Memastikan aplikasi berjalan

1. Login menggunakan akun `admin`.
2. Buka menu **Pelanggan**.
3. Pastikan empat data pelanggan sintetis tampil.
4. Logout, kemudian login menggunakan akun `staff`.
5. Pastikan dashboard dan daftar pelanggan dapat dibuka.

### C.4. Mengenali struktur folder

| File/folder | Fungsi |
|---|---|
| `login.php` | Form dan proses autentikasi |
| `includes/auth.php` | Pemeriksaan apakah pengguna sudah login |
| `dashboard.php` | Halaman dashboard |
| `customers.php` | Daftar dan pencarian pelanggan |
| `customer_detail.php` | Menampilkan detail pelanggan |
| `customer_save.php` | Endpoint untuk mengubah kota pelanggan |
| `api/customers.php` | API yang mengirimkan data pelanggan dalam JSON |
| `config/database.php` | Konfigurasi koneksi database |
| `sql/p13_customer_lab.sql` | Struktur tabel dan data awal |
| `assets/style.css` | Tampilan aplikasi |

**Catatan:** nomor baris yang disebutkan di modul mengacu pada versi awal paket aplikasi. Jika mahasiswa mengubah atau menambahkan kode, nomor baris dapat berubah. Gunakan nama file dan potongan kode sebagai penanda utama.

---

## D. Cara Mengerjakan Setiap Praktik

Untuk setiap kerentanan, mahasiswa harus mengisi enam tahap berikut:

1. **Amati:** jalankan fitur aplikasi yang berkaitan.
2. **Temukan:** buka file dan baris kode yang ditunjukkan.
3. **Jelaskan:** tuliskan mengapa kode tersebut menjadi celah keamanan.
4. **Perbaiki:** ubah kode atau konfigurasi sesuai petunjuk.
5. **Uji ulang:** jalankan skenario verifikasi setelah perbaikan.
6. **Dokumentasikan:** simpan bukti sebelum dan sesudah perbaikan.

---

# PRAKTIK 1 – MENUTUP SQL INJECTION

## 1.1. Tujuan

Mahasiswa mampu menemukan query SQL yang menggunakan input pengguna secara langsung dan menggantinya dengan **prepared statement**.

## 1.2. Lokasi kerentanan

Terdapat dua lokasi utama:

**Lokasi A – `login.php`, baris 7–15**

Perhatikan potongan berikut:

```php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT id, username, full_name, role FROM users
        WHERE username = '$username' AND password = '$password' LIMIT 1";
$result = $conn->query($sql);
```

**Apa masalahnya?**

Nilai `$username` dan `$password` berasal dari form yang dikirim pengguna. Nilai tersebut ditempelkan langsung ke dalam teks perintah SQL. Akibatnya, input pengguna dapat diperlakukan sebagai bagian dari struktur query, bukan sekadar nilai data.

**Lokasi B – `customers.php`, baris 4–8**

```php
$q = $_GET['q'] ?? '';

$sql = "SELECT id, name, email, phone, city FROM customers
        WHERE name LIKE '%$q%' OR email LIKE '%$q%' ORDER BY id DESC";
$result = $conn->query($sql);
```

**Apa masalahnya?**

Parameter pencarian `q` juga ditempelkan langsung ke query. Dengan demikian, fitur pencarian memiliki pola kelemahan yang sama.

## 1.3. Dampak

- Logika query dapat berubah akibat input yang tidak diperlakukan sebagai data.
- Proses autentikasi berpotensi dilewati.
- Data yang dikembalikan query dapat menjadi tidak sesuai dengan maksud pencarian.
- Kerahasiaan dan integritas informasi berisiko terganggu.

## 1.4. Langkah perbaikan A – Query login

1. Buka `login.php`.
2. Temukan query pada baris 13–15.
3. Jangan lagi menyusun query dengan memasukkan variabel ke dalam string SQL.
4. Gunakan placeholder `?`.
5. Ikat nilai username menggunakan `bind_param()`.
6. Jalankan query dengan `execute()`.

Gunakan pola berikut sebagai dasar perbaikan query login. Penyesuaian kolom password dilanjutkan pada Praktik 3.

```php
$stmt = $conn->prepare(
    "SELECT id, username, full_name, role
     FROM users
     WHERE username = ?
     LIMIT 1"
);

$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
```

**Mengapa lebih aman?**

Placeholder `?` memisahkan struktur query dengan nilai input. Nilai username dikirim sebagai parameter, sehingga tidak digabungkan menjadi sintaks SQL.

## 1.5. Langkah perbaikan B – Query pencarian

1. Buka `customers.php`.
2. Temukan query pada baris 6–8.
3. Ganti query dengan placeholder untuk dua kondisi pencarian.
4. Siapkan pola pencarian menggunakan `%` di dalam nilai parameter.
5. Ikat parameter menggunakan `bind_param()`.

Contoh:

```php
$q = $_GET['q'] ?? '';
$keyword = '%' . $q . '%';

$stmt = $conn->prepare(
    "SELECT id, name, email, phone, city
     FROM customers
     WHERE name LIKE ? OR email LIKE ?
     ORDER BY id DESC"
);

$stmt->bind_param("ss", $keyword, $keyword);
$stmt->execute();
$result = $stmt->get_result();
```

## 1.6. Cara menemukan indikasi SQL Injection melalui URL

Bagian ini khusus menguji fitur pencarian pada aplikasi laboratorium lokal. Parameter pencarian dikirim melalui URL dengan metode HTTP GET.

### A. Kenali parameter URL

1. Login ke aplikasi.
2. Buka menu **Pelanggan**.
3. Ketik `Andi` pada kotak pencarian, lalu klik **Cari**.
4. Perhatikan alamat pada address bar. Bentuknya akan menyerupai:

```text
http://localhost/P13_Customer_Management_Lab/customers.php?q=Andi
```

5. Bagian `q=Andi` adalah parameter query string. Nama parameternya `q`, sedangkan nilainya `Andi`.
6. Pada source code `customers.php`, parameter tersebut dibaca melalui:

```php
$q = $_GET['q'] ?? '';
```

Artinya, nilai `q` berasal dari URL dan harus dianggap sebagai input yang tidak tepercaya.

### B. Lakukan pemeriksaan awal secara aman

1. Pastikan alamat masih menggunakan `localhost`.
2. Uji pencarian normal, misalnya:

```text
http://localhost/P13_Customer_Management_Lab/customers.php?q=Andi
```

3. Catat hasilnya: data Andi seharusnya ditemukan.
4. Selanjutnya, uji karakter tanda petik tunggal yang di-URL-encode:

```text
http://localhost/P13_Customer_Management_Lab/customers.php?q=%27
```

`%27` adalah representasi URL-encoded dari karakter apostrof (`'`).
5. Amati apakah perilaku halaman berubah, misalnya hasil pencarian tidak tampil sebagaimana mestinya atau terjadi kegagalan query.
6. Jangan mencoba payload untuk mengambil data, mengubah data, menghapus tabel, atau mengakses sistem lain.

**Penting:** perubahan hasil atau halaman kosong saja belum membuktikan SQL Injection. Itu hanya indikasi untuk ditelusuri. Mahasiswa harus mengonfirmasi penyebabnya dengan membaca source code dan menemukan bahwa nilai `$_GET['q']` digabungkan langsung ke query SQL.

### C. Telusuri hubungan URL dengan query SQL

Bandingkan tiga bagian berikut:

| Tahap | Lokasi | Penjelasan |
|---|---|---|
| Input URL | `customers.php?q=...` | Pengguna mengirim nilai parameter `q` |
| Pengambilan input | `$_GET['q']` | PHP membaca nilai dari URL |
| Penyusunan query | `$sql = "... '$q' ..."` | Nilai input ditempelkan langsung ke SQL |

Pertanyaan analisis:
1. Parameter URL mana yang dikendalikan pengguna?
2. Di baris mana parameter tersebut dibaca?
3. Di baris mana nilainya digabungkan ke query?
4. Mengapa pola tersebut berisiko?
5. Apakah prepared statement pada versi perbaikan memisahkan nilai input dari struktur SQL?

### D. Cara mengonfirmasi tanpa membocorkan error ke browser

Pada aplikasi ini, kegagalan `$conn->query()` tidak ditampilkan secara eksplisit kepada pengguna. Karena itu, halaman kosong bukan bukti tunggal. Konfirmasi utama dilakukan dengan pemeriksaan source code. Jika dosen perlu memperlihatkan error untuk demonstrasi, aktifkan pencatatan error hanya pada lingkungan lokal dan lihat PHP/Apache error log XAMPP. Jangan menampilkan detail query atau pesan database kepada pengguna aplikasi.

### E. Verifikasi setelah perbaikan

Setelah query diganti dengan prepared statement:

1. Ulangi pencarian `Andi`.
2. Ulangi pencarian `bunga@example.test`.
3. Ulangi pemeriksaan dengan URL `?q=%27`.
4. Pastikan aplikasi tetap merespons normal dan input diperlakukan sebagai nilai pencarian biasa.
5. Bandingkan hasil sebelum dan sesudah perbaikan.

**Bukti yang dikumpulkan:** screenshot URL pencarian normal, URL uji `%27`, hasil pemeriksaan source code, serta hasil setelah prepared statement diterapkan.

**Batas cakupan:** pemeriksaan URL ini berlaku untuk SQL Injection pada fitur pencarian `customers.php`. Kerentanan pada `login.php` menggunakan metode POST, sehingga input login tidak dikirim melalui query string URL. Pemeriksaannya dilakukan melalui form login dan penelusuran kode pada `login.php`.

## 1.6. Pengujian setelah perbaikan

1. Buka halaman daftar pelanggan.
2. Cari nama `Andi`.
3. Pastikan hasil pencarian tetap menampilkan data yang sesuai.
4. Cari alamat email `bunga@example.test`.
5. Pastikan pencarian email tetap bekerja.
6. Coba masukkan karakter tanda petik tunggal sebagai bagian dari kata pencarian. Aplikasi tidak boleh mengalami kesalahan SQL atau mengubah cakupan hasil secara tidak semestinya.
7. Pastikan login dengan akun praktikum tetap berjalan setelah Praktik 3 diselesaikan.

**Bukti yang dikumpulkan:** potongan query sebelum dan sesudah perbaikan serta screenshot hasil pencarian.

---

# PRAKTIK 2 – MEMPERBAIKI BROKEN ACCESS CONTROL

## 2.1. Tujuan

Mahasiswa mampu membedakan autentikasi dan otorisasi, kemudian memastikan setiap pengguna hanya dapat mengakses fungsi dan data sesuai haknya.

## 2.2. Lokasi kerentanan

**Lokasi A – `includes/auth.php`, baris 1–6**

```php
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
```

Kode tersebut hanya memeriksa apakah pengguna sudah login. Kode belum memeriksa apakah pengguna memiliki peran yang diizinkan untuk menjalankan suatu tindakan.

**Lokasi B – `customer_detail.php`, baris 4–9**

```php
$id = $_GET['id'] ?? 0;

$stmt = $conn->query("SELECT * FROM customers WHERE id = " . (int)$id);
$customer = $stmt ? $stmt->fetch_assoc() : null;
```

**Apa masalahnya?**

- Setiap pengguna yang sudah login dapat meminta detail pelanggan.
- Tidak ada pemeriksaan role sebelum data ditampilkan.
- Pengguna dapat mengganti nilai parameter `id` pada URL untuk meminta record lain.

Contoh alamat halaman:

```text
http://localhost/P13_Customer_Management_Lab/customer_detail.php?id=1
```

Mengganti nilai `id` tidak boleh menjadi cara untuk memperoleh hak akses yang sebenarnya tidak dimiliki pengguna.

**Lokasi C – `customer_save.php`, baris 5–12**

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $city = $_POST['city'] ?? '';
    $stmt = $conn->prepare("UPDATE customers SET city = ? WHERE id = ?");
    $stmt->bind_param("si", $city, $id);
    $stmt->execute();
}
```

**Apa masalahnya?**

Endpoint ini hanya mensyaratkan pengguna sudah login. Belum ada pembatasan bahwa perubahan data hanya boleh dilakukan oleh admin.

## 2.3. Kebijakan akses yang digunakan dalam praktikum

Gunakan kebijakan berikut agar semua kelompok mempunyai acuan penilaian yang sama.

| Fitur | Admin | Staff |
|---|---|---|
| Login dan dashboard | Boleh | Boleh |
| Melihat daftar pelanggan | Boleh | Boleh |
| Melihat detail pelanggan | Boleh | Tidak boleh |
| Mengubah data pelanggan | Boleh | Tidak boleh |
| Mengakses API data pelanggan | Boleh sesuai atribut yang diizinkan | Boleh hanya data ringkas yang diizinkan |

Kebijakan tersebut merupakan aturan aplikasi yang ditetapkan untuk latihan, bukan aturan universal bagi semua sistem.

## 2.4. Langkah perbaikan

1. Buka `includes/auth.php`.
2. Pertahankan pemeriksaan login yang sudah tersedia.
3. Tambahkan fungsi pemeriksaan role agar dapat digunakan oleh halaman lain.

Contoh fungsi:

```php
function requireRole($allowedRoles) {
    if (!in_array($_SESSION['role'] ?? '', $allowedRoles, true)) {
        http_response_code(403);
        exit('403 - Anda tidak memiliki hak akses.');
    }
}
```

4. Buka `customer_detail.php`.
5. Setelah pemanggilan `auth.php`, tambahkan pemeriksaan bahwa hanya admin yang dapat membuka detail.

```php
require __DIR__ . '/includes/auth.php';
requireRole(['admin']);
```

6. Buka `customer_save.php`.
7. Tambahkan pemeriksaan role admin sebelum proses perubahan data.

```php
require __DIR__ . '/includes/auth.php';
requireRole(['admin']);
```

8. Pastikan pemeriksaan dilakukan di sisi server. Menyembunyikan tombol atau menu pada tampilan saja tidak cukup.

## 2.5. Pengujian setelah perbaikan

1. Login sebagai `staff`.
2. Buka daftar pelanggan. Akses harus diizinkan.
3. Coba buka URL detail pelanggan dengan `id=1`. Aplikasi harus menolak akses dengan HTTP 403.
4. Login sebagai `admin`.
5. Buka URL detail yang sama. Akses harus diizinkan.
6. Uji endpoint perubahan data sebagai staff. Permintaan harus ditolak.
7. Uji endpoint perubahan data sebagai admin. Perubahan boleh diproses.

**Bukti yang dikumpulkan:** screenshot penolakan akses staff dan keberhasilan akses admin.

---

# PRAKTIK 3 – MEMPERBAIKI WEAK AUTHENTICATION

## 3.1. Tujuan

Mahasiswa mampu memperbaiki penyimpanan password dan proses autentikasi agar password tidak disimpan sebagai teks biasa.

## 3.2. Lokasi kerentanan

**Lokasi A – `sql/p13_customer_lab.sql`, baris 8–20**

Perhatikan definisi tabel:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff'
);
```

Data awal:

```sql
INSERT INTO users (username, password, full_name, role) VALUES
('admin', 'admin123', 'Administrator Praktikum', 'admin'),
('staff', 'staff123', 'Staf Praktikum', 'staff');
```

**Apa masalahnya?**

Password disimpan langsung dalam kolom `password`. Jika tabel terbaca oleh pihak yang tidak berwenang, password dapat diketahui tanpa proses pemulihan atau penebakan hash.

**Lokasi B – `login.php`, baris 13–18**

```php
WHERE username = '$username' AND password = '$password' LIMIT 1
```

Aplikasi membandingkan password yang dimasukkan dengan password teks biasa di database.

**Lokasi C – `login.php`, baris 19–24**

Setelah login berhasil, aplikasi langsung mengisi session tanpa regenerasi ID session.

## 3.3. Langkah perbaikan A – Mengubah struktur tabel

1. Buka phpMyAdmin.
2. Pilih database `p13_customer_lab`.
3. Buka tab SQL.
4. Jalankan perintah berikut:

```sql
ALTER TABLE users
CHANGE password password_hash VARCHAR(255) NOT NULL;
```

Perintah ini baru mengubah nama kolom. Nilai lama masih berupa password teks biasa dan harus diganti dengan hash.

## 3.4. Langkah perbaikan B – Menghasilkan password hash

PHP menyediakan `password_hash()` untuk membuat hash password.

Buat file sementara bernama `generate_hash.php` pada folder aplikasi:

```php
<?php
echo password_hash('admin123', PASSWORD_DEFAULT);
echo "<br>";
echo password_hash('staff123', PASSWORD_DEFAULT);
```

1. Buka file tersebut melalui browser lokal.
2. Salin kedua hasil hash.
3. Jalankan perintah SQL dengan nilai hash hasil generate:

```sql
UPDATE users
SET password_hash = 'HASH_ADMIN_HASIL_GENERATE'
WHERE username = 'admin';

UPDATE users
SET password_hash = 'HASH_STAFF_HASIL_GENERATE'
WHERE username = 'staff';
```

4. Ganti teks placeholder dengan hash yang benar-benar dihasilkan PHP.
5. Hapus `generate_hash.php` setelah digunakan.

Jangan menyimpan file pembuat hash tersebut sebagai halaman publik atau membiarkannya tersedia setelah praktikum.

## 3.5. Langkah perbaikan C – Memperbaiki proses login

Setelah Praktik 1 dan perubahan struktur tabel dilakukan, proses login harus:
1. Mengambil akun berdasarkan username menggunakan prepared statement.
2. Mengambil kolom `password_hash`.
3. Memeriksa password menggunakan `password_verify()`.
4. Membuat session hanya jika verifikasi berhasil.
5. Memperbarui ID session setelah login berhasil.

Contoh inti proses autentikasi:

```php
$stmt = $conn->prepare(
    "SELECT id, username, password_hash, full_name, role
     FROM users WHERE username = ? LIMIT 1"
);

$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];

    header('Location: dashboard.php');
    exit;
}

$error = 'Username atau password tidak sesuai.';
```

Tambahkan pembatasan percobaan login sederhana sebagai pengembangan tambahan. Jangan menampilkan pesan yang membedakan username tidak terdaftar dengan password yang salah.

## 3.6. Pengujian setelah perbaikan

1. Periksa tabel `users` di phpMyAdmin. Pastikan kolom yang digunakan adalah `password_hash`.
2. Pastikan nilai password bukan lagi `admin123` atau `staff123` dalam bentuk teks biasa.
3. Login sebagai admin dengan password awal yang sama.
4. Login sebagai staff.
5. Masukkan password yang salah dan pastikan login ditolak.
6. Pastikan session ID diperbarui setelah login berhasil.

**Bukti yang dikumpulkan:** struktur tabel, contoh nilai hash (jangan mengungkap password), dan hasil pengujian login.

---

# PRAKTIK 4 – MENUTUP SENSITIVE DATA EXPOSURE

## 4.1. Tujuan

Mahasiswa mampu membatasi informasi yang dikirimkan aplikasi agar hanya data yang diperlukan dan diizinkan yang diterima pengguna.

## 4.2. Lokasi kerentanan

**Lokasi A – `api/customers.php`, baris 6–17**

```php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = $id ? "SELECT * FROM customers WHERE id = $id" : "SELECT * FROM customers";
$result = $conn->query($sql);

$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}
echo json_encode(['data' => $data], JSON_PRETTY_PRINT);
```

**Apa masalahnya?**

Query menggunakan `SELECT *`, sehingga seluruh kolom tabel dikirim sebagai respons JSON.

Kolom yang tersedia pada tabel `customers`:

| Kolom | Contoh isi |
|---|---|
| id | 1 |
| name | Andi Saputra |
| email | andi@example.test |
| phone | 081200000101 |
| city | Cilacap |
| address | Jl. Melati No. 10, Cilacap |
| internal_notes | Catatan internal pelanggan |
| created_at | Waktu pembuatan data |

Tidak semua informasi tersebut dibutuhkan oleh setiap pemakai API.

**Lokasi B – `customer_detail.php`, baris 15–21**

Halaman detail menampilkan alamat dan catatan internal pelanggan. Data ini harus dilindungi berdasarkan kebijakan akses, bukan diberikan kepada semua pengguna yang sudah login.

## 4.3. Langkah perbaikan A – Membatasi atribut API

1. Buka `api/customers.php`.
2. Ganti `SELECT *` dengan daftar kolom yang secara eksplisit diizinkan.
3. Untuk respons daftar pelanggan, gunakan atribut ringkas seperti `id`, `name`, dan `city`.
4. Jangan mengirim `address` dan `internal_notes` melalui endpoint daftar.
5. Gunakan prepared statement jika endpoint menerima parameter ID.
6. Terapkan pemeriksaan role sesuai kebijakan API pada Praktik 2.

Contoh query untuk data ringkas:

```php
$sql = "SELECT id, name, city FROM customers";
$result = $conn->query($sql);
```

Untuk kebutuhan detail, buat respons terpisah yang hanya dapat diakses oleh role yang berwenang.

## 4.4. Langkah perbaikan B – Memeriksa keluaran API

1. Login ke aplikasi.
2. Buka alamat:

```text
http://localhost/P13_Customer_Management_Lab/api/customers.php
```

3. Perhatikan respons JSON.
4. Identifikasi atribut yang dikirimkan.
5. Setelah perbaikan, muat ulang endpoint.
6. Pastikan respons hanya memuat atribut yang telah ditentukan.
7. Pastikan catatan internal dan alamat tidak muncul pada endpoint ringkas.

**Bukti yang dikumpulkan:** screenshot atau salinan respons JSON sebelum dan sesudah perbaikan.

---

# PRAKTIK 5 – MENERAPKAN LEAST PRIVILEGE PADA DATABASE

## 5.1. Tujuan

Mahasiswa mampu mengganti penggunaan akun administrator database dengan akun khusus aplikasi yang memiliki hak minimum.

## 5.2. Lokasi kerentanan

**Lokasi – `config/database.php`, baris 4–9**

```php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'p13_customer_lab';
$DB_USER = 'root';
$DB_PASS = '';
```

**Apa masalahnya?**

Aplikasi menggunakan akun `root` tanpa password pada konfigurasi default XAMPP. Akun tersebut merupakan akun administrator database dan tidak seharusnya digunakan oleh aplikasi sehari-hari.

Jika aplikasi mengalami kompromi, hak akses yang terlalu luas dapat memperbesar dampak.

## 5.3. Menentukan kebutuhan hak akses aplikasi

Periksa operasi yang dilakukan aplikasi:

| Tabel | Operasi yang diperlukan |
|---|---|
| users | SELECT |
| customers | SELECT, UPDATE |
| audit_logs | INSERT |

Untuk latihan ini, aplikasi tidak memerlukan hak administrasi database. Aplikasi juga tidak memerlukan hak `DROP`, `ALTER`, `CREATE USER`, atau `GRANT`.

## 5.4. Langkah perbaikan

1. Buka phpMyAdmin.
2. Pilih tab SQL.
3. Buat akun database khusus aplikasi:

```sql
CREATE USER 'p13_app'@'localhost'
IDENTIFIED BY 'GantiDenganPasswordKuat!';
```

4. Berikan hak minimum:

```sql
GRANT SELECT ON p13_customer_lab.users
TO 'p13_app'@'localhost';

GRANT SELECT, UPDATE ON p13_customer_lab.customers
TO 'p13_app'@'localhost';

GRANT INSERT ON p13_customer_lab.audit_logs
TO 'p13_app'@'localhost';
```

5. Periksa hak yang diberikan melalui menu User accounts atau perintah `SHOW GRANTS`.
6. Buka `config/database.php`.
7. Ganti konfigurasi akun database:

```php
$DB_USER = 'p13_app';
$DB_PASS = 'GantiDenganPasswordKuat!';
```

8. Simpan dan jalankan ulang aplikasi.
9. Uji login, daftar pelanggan, dan fitur perubahan data.
10. Pastikan aplikasi tetap berjalan menggunakan akun terbatas.

**Catatan:** jika fitur aplikasi dikembangkan dan memerlukan operasi tambahan, hak akses harus dievaluasi kembali. Jangan memberikan hak lebih luas hanya agar aplikasi tidak menampilkan error.

## 5.5. Pengujian setelah perbaikan

- Aplikasi dapat membaca data pengguna.
- Aplikasi dapat membaca data pelanggan.
- Aplikasi dapat memperbarui data pelanggan.
- Aplikasi dapat menambahkan audit log.
- Akun aplikasi tidak memiliki hak administrator global.

**Bukti yang dikumpulkan:** konfigurasi koneksi tanpa menampilkan password, hasil `SHOW GRANTS`, dan hasil uji aplikasi.

---

# PRAKTIK 6 – MENAMBAHKAN AUDIT LOGGING

## 6.1. Tujuan

Mahasiswa mampu mencatat aktivitas penting agar perubahan data dapat ditelusuri berdasarkan pengguna, tindakan, objek, dan waktu.

## 6.2. Lokasi kerentanan

**Lokasi A – `customer_save.php`, baris 7–14**

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $city = $_POST['city'] ?? '';
    $stmt = $conn->prepare("UPDATE customers SET city = ? WHERE id = ?");
    $stmt->bind_param("si", $city, $id);
    $stmt->execute();
}
header('Location: customers.php');
exit;
```

**Apa masalahnya?**

Aplikasi melakukan perubahan data pelanggan, tetapi tidak menyimpan catatan siapa yang melakukan perubahan dan kapan perubahan dilakukan.

**Lokasi B – `sql/p13_customer_lab.sql`, baris 39–46**

Tabel `audit_logs` sebenarnya sudah disediakan:

```sql
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Namun, aplikasi belum menggunakan tabel tersebut untuk mencatat aktivitas.

## 6.3. Menentukan informasi yang dicatat

Untuk perubahan kota pelanggan, catat:

| Atribut | Isi |
|---|---|
| user_id | ID pengguna yang melakukan perubahan |
| action | CUSTOMER_UPDATE |
| description | Informasi perubahan record yang tidak mengandung rahasia |
| ip_address | Alamat sumber permintaan |
| created_at | Waktu pencatatan otomatis oleh database |

Jangan mencatat password, hash password, token, atau rahasia autentikasi.

## 6.4. Langkah perbaikan

1. Buat file `includes/audit.php`.
2. Buat fungsi untuk menyimpan audit event.
3. Gunakan prepared statement.
4. Panggil fungsi tersebut setelah perubahan data berhasil.
5. Pastikan ID pengguna diambil dari session yang telah terautentikasi.

Contoh fungsi:

```php
<?php
function writeAuditLog($conn, $userId, $action, $description) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $stmt = $conn->prepare(
        "INSERT INTO audit_logs
         (user_id, action, description, ip_address)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isss",
        $userId,
        $action,
        $description,
        $ip
    );

    return $stmt->execute();
}
```

6. Buka `customer_save.php`.
7. Tambahkan pemanggilan file helper setelah koneksi database.
8. Setelah query UPDATE berhasil, panggil fungsi pencatatan:

```php
require __DIR__ . '/includes/audit.php';

if ($stmt->execute()) {
    writeAuditLog(
        $conn,
        (int)$_SESSION['user_id'],
        'CUSTOMER_UPDATE',
        'Perubahan kota pelanggan dengan ID ' . $id
    );
}
```

9. Pastikan pemanggilan fungsi hanya dilakukan setelah perubahan berhasil.
10. Hindari menyimpan nilai rahasia atau seluruh isi data pelanggan ke dalam log.

## 6.5. Pengujian setelah perbaikan

1. Login sebagai admin.
2. Lakukan perubahan kota pelanggan melalui endpoint `customer_save.php`.
3. Buka phpMyAdmin.
4. Pilih tabel `audit_logs`.
5. Periksa apakah aktivitas tercatat.
6. Cocokkan `user_id`, `action`, deskripsi, dan waktu.
7. Pastikan tidak ada password atau token dalam log.

**Bukti yang dikumpulkan:** hasil perubahan data dan record audit log yang terbentuk.

---

# E. PENGUJIAN INTEGRASI AKHIR

Setelah seluruh perbaikan selesai, lakukan pengujian menyeluruh.

| No. | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Login dengan akun admin yang benar | Berhasil |
| 2 | Login dengan password salah | Ditolak |
| 3 | Pencarian pelanggan | Hasil sesuai kata kunci |
| 4 | Staff membuka detail pelanggan | Ditolak |
| 5 | Admin membuka detail pelanggan | Diizinkan |
| 6 | Staff mencoba mengubah data | Ditolak |
| 7 | API daftar pelanggan | Hanya mengirim atribut yang diizinkan |
| 8 | Aplikasi menggunakan akun DB khusus | Berhasil |
| 9 | Akun DB mencoba operasi di luar haknya | Ditolak |
| 10 | Admin mengubah data pelanggan | Berhasil dan tercatat di audit log |

## F. HUBUNGAN DENGAN PRINSIP KEAMANAN INFORMASI

| Prinsip | Implementasi dalam praktikum |
|---|---|
| Confidentiality | Pembatasan akses, pembatasan atribut API, dan perlindungan password |
| Integrity | Prepared statement, otorisasi perubahan data, dan pembatasan hak database |
| Availability | Penggunaan hak database yang sesuai kebutuhan serta menjaga fungsi aplikasi tetap berjalan |
| Authenticity | Verifikasi password dan pengelolaan sesi |
| Accountability | Audit logging untuk aktivitas penting |

## G. LUARAN PRAKTIKUM

Setiap kelompok mengumpulkan:

1. Source code aplikasi hasil perbaikan.
2. Security Implementation Report.
3. Checklist pengujian sebelum dan sesudah perbaikan.
4. Bukti screenshot atau keluaran pengujian.
5. Penjelasan hubungan kontrol dengan prinsip keamanan informasi.

## H. FORMAT SECURITY IMPLEMENTATION REPORT

### 1. Identitas
Nama kelompok, anggota, tanggal, dan lingkungan praktikum.

### 2. Ringkasan aplikasi
Jelaskan fungsi utama Customer Management System.

### 3. Hasil identifikasi kerentanan

| No. | Kerentanan | File dan lokasi kode | Penyebab | Dampak |
|---|---|---|---|---|
| 1 | SQL Injection | | | |
| 2 | Broken Access Control | | | |
| 3 | Weak Authentication | | | |
| 4 | Sensitive Data Exposure | | | |
| 5 | Excessive Database Privileges | | | |
| 6 | Missing Audit Logging | | | |

### 4. Implementasi perbaikan
Jelaskan perubahan yang dilakukan untuk setiap kerentanan. Sertakan potongan kode atau konfigurasi yang relevan.

### 5. Hasil pengujian
Sertakan bukti kondisi sebelum dan sesudah perbaikan.

### 6. Evaluasi
Jelaskan prinsip keamanan informasi yang diperkuat oleh setiap kontrol.

### 7. Kesimpulan
Simpulkan kerentanan yang berhasil ditutup dan risiko yang masih tersisa.

---

## I. CHECKLIST PENYELESAIAN MAHASISWA

- [ ] Aplikasi berhasil dijalankan secara lokal.
- [ ] Lokasi enam kerentanan berhasil ditemukan.
- [ ] Penyebab dan dampak setiap kerentanan dijelaskan.
- [ ] Query login dan pencarian menggunakan prepared statement.
- [ ] Pemeriksaan hak akses dilakukan di sisi server.
- [ ] Password disimpan dalam bentuk hash.
- [ ] Respons API dibatasi sesuai kebutuhan.
- [ ] Aplikasi menggunakan akun database dengan hak minimum.
- [ ] Aktivitas perubahan data tercatat.
- [ ] Seluruh skenario pengujian ulang telah dijalankan.
- [ ] Security Implementation Report telah disusun.
