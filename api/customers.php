
<?php
require __DIR__ . '/../includes/auth.php';
requireRole(['admin', 'staff']);
require __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$data = [];

if ($id > 0) {

    // Detail pelanggan hanya boleh diakses admin
    requireRole(['admin']);

    $stmt = $conn->prepare(
        "SELECT id, name, email, phone, city, address
         FROM customers
         WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    // Daftar pelanggan hanya menampilkan data ringkas
    $sql = "SELECT id, name, city FROM customers";
    $result = $conn->query($sql);
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode(['data' => $data], JSON_PRETTY_PRINT);
