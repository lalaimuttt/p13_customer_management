<?php
require __DIR__ . '/includes/auth.php';
requireRole(['admin']);
require __DIR__ . '/config/database.php';
$id = $_GET['id'] ?? 0;

// LAB VULNERABILITY #2: Broken Access Control – no role/record-level authorization.
// Any authenticated account can request any customer record by changing the ID.
$stmt = $conn->query("SELECT * FROM customers WHERE id = " . (int)$id);
$customer = $stmt ? $stmt->fetch_assoc() : null;
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Detail Pelanggan</title><link rel="stylesheet" href="assets/style.css"></head><body>
<?php include __DIR__ . '/includes/nav.php'; ?><main class="container">
<div class="page-head"><div><p class="eyebrow">CUSTOMER RECORD</p><h1>Detail Pelanggan</h1></div><a href="customers.php">Kembali</a></div>
<?php if ($customer): ?><section class="panel detail-grid">
<div><span class="muted">Nama</span><strong><?= htmlspecialchars($customer['name']) ?></strong></div>
<div><span class="muted">Email</span><strong><?= htmlspecialchars($customer['email']) ?></strong></div>
<div><span class="muted">Telepon</span><strong><?= htmlspecialchars($customer['phone']) ?></strong></div>
<div><span class="muted">Kota</span><strong><?= htmlspecialchars($customer['city']) ?></strong></div>
<div class="wide"><span class="muted">Alamat</span><strong><?= htmlspecialchars($customer['address']) ?></strong></div>
<div class="wide"><span class="muted">Catatan internal</span><strong><?= htmlspecialchars($customer['internal_notes']) ?></strong></div>
</section><?php else: ?><div class="alert">Data tidak ditemukan.</div><?php endif; ?>
</main></body></html>
