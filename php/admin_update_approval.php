<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Unauthorized');
}

$id     = intval($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if ($id <= 0 || !in_array($status, ['approved','rejected'])) {
    http_response_code(400);
    exit('Invalid data');
}

mysqli_query($conn, "
    UPDATE orders 
    SET approval_status = '$status'
    WHERE id = '$id'
");

echo 'OK';
