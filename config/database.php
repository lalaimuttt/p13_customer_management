<?php
// LAB VULNERABILITY #5: the application connects using the database superuser.
// Students must replace this with a dedicated least-privilege account.
$DB_HOST = 'localhost';
$DB_NAME = 'p13_customer_lab';
$DB_USER = 'p13_app';
$DB_PASS = 'DELAAPRIANI0505';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed: ' . htmlspecialchars($conn->connect_error));
}
$conn->set_charset('utf8mb4');
