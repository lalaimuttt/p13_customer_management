<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/database.php';
$q = $_GET['q'] ?? '';

$sql = "SELECT id, name, email, phone, city FROM customers
        WHERE name LIKE ? OR email LIKE ?
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$keyword = "%$q%";
$stmt->bind_param("ss", $keyword, $keyword);
$stmt->execute();

$result = $stmt->get_result();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data Pelanggan</title><link rel="stylesheet" href="assets/style.css"></head><body>
<?php include __DIR__ . '/includes/nav.php'; ?>
<main class="container"><div class="page-head"><div><p class="eyebrow">CUSTOMER DIRECTORY</p><h1>Data Pelanggan</h1><p class="muted">Daftar pelanggan terdaftar dalam sistem.</p></div></div>
<section class="panel"><form class="search" method="get"><input name="q" placeholder="Cari nama atau email..." value="<?= htmlspecialchars($q) ?>"><button class="btn primary">Cari</button></form>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Kota</th><th></th></tr></thead><tbody>
<?php if ($result): while ($row = $result->fetch_assoc()): ?>
<tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= htmlspecialchars($row['email']) ?></td><td><?= htmlspecialchars($row['phone']) ?></td><td><?= htmlspecialchars($row['city']) ?></td><td><a href="customer_detail.php?id=<?= (int)$row['id'] ?>">Detail</a></td></tr>
<?php endwhile; endif; ?>
</tbody></table></div></section></main></body></html>
