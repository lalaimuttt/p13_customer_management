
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
