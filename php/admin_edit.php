<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) die('Order tidak ditemukan');
$q = mysqli_query($conn, "
    SELECT 
        o.*,
        u.name AS nama_user,
        COALESCE(p.payment_status, 'pending') AS payment_status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN payments p ON p.order_id = o.id
    WHERE o.id = '$id'
");
$order = mysqli_fetch_assoc($q);
if (!$order) die('Data order tidak ditemukan');
if (isset($_POST['update'])) {

    $approval = $_POST['approval_status'];
    $payment  = $_POST['payment_status'];
    $process  = $_POST['process_status'];
    $note     = $_POST['admin_note'];

    if ($approval === 'rejected') {
        $process = 'pickup';
    }
    if ($approval !== 'approved') {
        $process = 'pickup';
    }
    if ($payment === 'refund') {
        $approval = 'rejected';
        $process  = 'pickup';
    }

    mysqli_query($conn, "
        UPDATE orders 
        SET 
            approval_status = '$approval',
            process_status  = '$process',
            admin_note      = '$note'
        WHERE id = '$id'
    ");

    $cek = mysqli_query($conn, "SELECT id FROM payments WHERE order_id='$id'");
    if (mysqli_num_rows($cek)) {
        mysqli_query($conn, "
            UPDATE payments 
            SET payment_status='$payment'
            WHERE order_id='$id'
        ");
    } else {
        mysqli_query($conn, "
            INSERT INTO payments (order_id, payment_status, payment_date)
            VALUES ('$id','$payment',NOW())
        ");
    }

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pesanan</title>

<link rel="stylesheet" href="../css/admin.css">
<link rel="stylesheet" href="../css/admin_edit.css">
<link rel="icon" type="image/png" href="../image/logoo.png">
</head>
<body>

<?php include 'header_admin.php'; ?>

<div class="edit-page">
<h2>Edit Pesanan</h2>

<div class="edit-card">
<form method="POST">

<div class="edit-form-group">
<label>Nama User</label>
<input type="text" value="<?= htmlspecialchars($order['nama_user']) ?>" disabled>
</div>

<div class="edit-grid">
<div class="edit-form-group">
<label>Status Approval</label>
<input type="hidden" name="approval_status" id="approval_status"
       value="<?= $order['approval_status'] ?>">

<div class="custom-select" id="approvalSelect">
<div class="selected"></div>
<div class="options">
<div class="option pending" data-value="pending">🕒 Pending</div>
<div class="option approved" data-value="approved">✅ Approved</div>
<div class="option rejected" data-value="rejected">❌ Declined</div>
</div>
</div>
</div>
<div class="edit-form-group">
<label>Status Proses</label>
<input type="hidden" name="process_status" id="process_status"
       value="<?= $order['process_status'] ?? 'pickup' ?>">

<div class="custom-select" id="processSelect">
<div class="selected"></div>
<div class="options">
<div class="option pickup" data-value="pickup">📦 Pickup</div>
<div class="option proses" data-value="proses">🧼 Proses</div>
<div class="option selesai" data-value="selesai">✅ Selesai</div>
</div>
</div>
</div>
<div class="edit-form-group">
<label>Status Payment</label>
<input type="hidden" name="payment_status" id="payment_status"
       value="<?= $order['payment_status'] ?>">

<div class="custom-select" id="paymentSelect">
<div class="selected"></div>
<div class="options">
<div class="option pending" data-value="pending">🕒 Pending</div>
<div class="option paid" data-value="paid">💰 Paid</div>
<div class="option refund" data-value="refund">🔄 Refund</div>
</div>
</div>
</div>

</div>

<div class="edit-form-group">
<label>Catatan Admin</label>
<textarea name="admin_note"><?= htmlspecialchars($order['admin_note']) ?></textarea>
</div>

<button type="submit" name="update" class="edit-btn-save">
Simpan Perubahan
</button>

</form>
</div>
</div>

<script src="../js/admin_edit.js"></script>
</body>
</html>
