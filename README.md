# P13 – Customer Management System (Intentionally Vulnerable)

A local-only PHP Native + MySQL teaching application for Praktikum 13.
It is deliberately vulnerable in six areas so students can identify and remediate them.

## IMPORTANT SAFETY NOTICE
- Run ONLY on a disconnected/local XAMPP environment (`localhost`).
- Do not upload this application to hosting, a public server, or a network-accessible machine.
- Use only the synthetic data included in this package.
- Do not reuse the vulnerable code in production.
- The `solution` folder is intentionally separate from the student application.

## Requirements
- XAMPP with Apache and MySQL/MariaDB
- PHP 8.0+ recommended
- Browser

## Installation
1. Extract the folder `P13_Customer_Management_Lab` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `sql/p13_customer_lab.sql`.
5. Check `config/database.php`. The default XAMPP account is `root` with an empty password.
6. Open `http://localhost/P13_Customer_Management_Lab/`.

## Synthetic accounts
| Username | Password | Role |
|---|---|---|
| admin | admin123 | admin |
| staff | staff123 | staff |

These credentials are intentionally weak for the exercise.

## Student task
Use the detailed student module in `docs/Modul_Mahasiswa_P13.md` (includes exact files, code locations, remediation guidance, and verification steps). Identify the six weaknesses, document their impact, remediate them, and demonstrate that the supplied verification scenarios no longer succeed.

## Package layout
- `index.php`, `login.php`, `logout.php`, `dashboard.php`
- `customers.php`, `customer_detail.php`, `customer_save.php`
- `api/customers.php`
- `config/database.php`
- `sql/p13_customer_lab.sql`
- `docs/Modul_Mahasiswa_P13.md`
- `docs/Panduan_Dosen_dan_Kunci.md`
- `docs/Checklist_Verifikasi.md`
- `solution/` secure reference snippets and SQL guidance

## Reset
Re-import `sql/p13_customer_lab.sql` in phpMyAdmin to restore the original lab state.
