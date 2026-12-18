
<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/database.php';

$total = $conn->query("SELECT COUNT(*) AS n FROM customers")->fetch_assoc()['n'];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/nav.php'; ?>

<main class="container">

    <div class="page-head">
        <div>
            <p class="eyebrow">OVERVIEW</p>
            <h1>Dashboard</h1>
            <p class="muted">
                Selamat datang, <?= htmlspecialchars($_SESSION['full_name']) ?>.
            </p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <span>Total pelanggan</span>
            <strong><?= (int)$total ?></strong>
        </div>
        <div class="stat">
            <span>Peran akun</span>
            <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>
        </div>
        <div class="stat">
            <span>Status sistem</span>
            <strong class="green">Aktif</strong>
        </div>
    </div>

    <section class="panel">
        <h2>Aktivitas praktikum</h2>
        <p>Aplikasi ini merupakan lingkungan latihan yang sengaja memiliki kelemahan keamanan. Gunakan data sintetis dan ikuti modul P13.</p>
        <a class="btn primary" href="customers.php">Buka data pelanggan</a>
    </section>

    <section class="panel">
        <h2>Form Pengujian Update Pelanggan</h2>
        <p>Gunakan form ini untuk menguji hak akses perubahan data pelanggan.</p>

        <form action="customer_save.php" method="POST">
            <label>ID Pelanggan</label>
            <input type="number" name="id" value="1" required>

            <br><br>

            <label>Kota Baru</label>
            <input type="text" name="city" value="Kota Pengujian" required>

            <br><br>

            <button type="submit" class="btn primary">
                Simpan Perubahan
            </button>
        </form>
    </section>

</main>
</body>
</html>
