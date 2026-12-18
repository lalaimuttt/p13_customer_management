
<?php
require __DIR__ . '/includes/auth.php';
requireRole(['admin']);
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/audit.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $city = $_POST['city'] ?? '';

    $stmt = $conn->prepare(
        "UPDATE customers SET city = ? WHERE id = ?"
    );

    $stmt->bind_param("si", $city, $id);

    if ($stmt->execute()) {
        writeAuditLog(
            $conn,
            (int)$_SESSION['user_id'],
            'CUSTOMER_UPDATE',
            'Perubahan kota pelanggan dengan ID ' . $id
        );
    }
}

header('Location: customers.php');
exit;
