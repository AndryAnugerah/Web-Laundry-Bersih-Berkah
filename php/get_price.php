<?php
include 'koneksi.php';

$shoe_type_id = $_GET['shoe_type_id'] ?? null;
$service_type = $_GET['service_type'] ?? null;

if (!$shoe_type_id || !$service_type) {
    echo json_encode(['price' => null]);
    exit;
}

$q = mysqli_query($conn, "
    SELECT price 
    FROM service_prices 
    WHERE shoe_type_id = '$shoe_type_id'
    AND service_type   = '$service_type'
    LIMIT 1
");

$row = mysqli_fetch_assoc($q);

echo json_encode([
    'price' => $row ? $row['price'] : null
]);
