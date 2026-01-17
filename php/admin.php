<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
$notifQ = mysqli_query($conn, "
    SELECT COUNT(*) AS total_baru
    FROM orders
    WHERE approval_status = 'pending'
");
$notifData = mysqli_fetch_assoc($notifQ);
$totalBaru = (int)$notifData['total_baru'];
$q = mysqli_query($conn, "
    SELECT 
        o.id,
        u.name AS nama_user,
        st.type_name AS jenis_sepatu,
        o.process_status,
        o.approval_status,
        o.admin_note,
        COALESCE(p.payment_status, 'pending') AS payment_status,
        o.created_at
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN shoe_types st ON o.shoe_type_name = st.type_name
    LEFT JOIN payments p ON p.order_id = o.id
    ORDER BY o.created_at DESC
");
$notifQ = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM orders
    WHERE approval_status = 'pending'
");
$notif = mysqli_fetch_assoc($notifQ);
$jumlahOrderBaru = (int)$notif['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin | Kelola Pesanan</title>
<link rel="stylesheet" href="../css/admin.css?v=<?= time() ?>">
    <link rel="icon" type="image/png" href="../image/logoo.png">
</head>
<body>

<?php include 'header_admin.php'; ?>

<div class="admin-container">

    <h2>Kelola Pesanan</h2>
    <div class="filter-bar">
        <button class="filter-btn active" data-filter="all">Semua</button>
        <button class="filter-btn" data-filter="incoming">Order Masuk</button>
        <button class="filter-btn" data-filter="pending">Pending</button>
        <button class="filter-btn" data-filter="approved">Approved</button>
        <button class="filter-btn" data-filter="declined">Declined</button>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Jenis Sepatu</th>
                    <th>Status Proses</th>
                    <th>Status Approval</th>
                    <th>Status Payment</th>
                    <th>Catatan Admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php $no = 1; while ($o = mysqli_fetch_assoc($q)):

                $processStatus  = $o['process_status'] ?: 'pickup';
                $approvalStatus = $o['approval_status'] ?: 'pending';
                $paymentStatus  = $o['payment_status'] ?: 'pending';
            ?>
                <tr class="<?= $approvalStatus === 'pending' ? 'row-new' : '' ?>"
                    data-order-id="<?= $o['id'] ?>"
                    data-process-status="<?= $processStatus ?>"
                    data-approval-status="<?= $approvalStatus ?>"
                    data-payment-status="<?= $paymentStatus ?>">

                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($o['nama_user']) ?></td>
                    <td><?= htmlspecialchars($o['jenis_sepatu']) ?></td>

                    <td>
                        <span class="badge badge-process <?= $processStatus ?>">
                            <?= strtoupper($processStatus) ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($approvalStatus === 'pending'): ?>
                            <span class="badge badge-pending">PENDING</span>
                        <?php else: ?>
                            <span class="badge badge-<?= $approvalStatus ?>">
                                <?= strtoupper($approvalStatus) ?>
                            </span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <span class="badge badge-payment <?= $paymentStatus ?>">
                            <?= strtoupper($paymentStatus) ?>
                        </span>
                    </td>

                    <td style="max-width:240px; font-size:13px; color:#475569;">
                        <?= $o['admin_note']
                            ? htmlspecialchars($o['admin_note'])
                            : '<em style="color:#94a3b8">-</em>' ?>
                    </td>

                    <td>
                        <a href="admin_edit.php?id=<?= $o['id'] ?>" class="btn">Edit</a>
                        <a href="admin.php?hapus=<?= $o['id'] ?>"
                           class="btn btn-danger btn-delete-order">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="../js/admin_order.js" defer></script>

<?php if ($jumlahOrderBaru > 0): ?>
<div id="admin-toast" class="toast-admin">
    <div class="toast-icon">🧺</div>
    <div class="toast-content">
        <strong>Order Baru Masuk</strong>
        <span>Ada <?= $jumlahOrderBaru ?> order menunggu approval</span>
    </div>
</div>
<?php endif; ?>
<div class="modal-overlay" id="orderDeleteModal">
    <div class="modal-box">
        <h3>Hapus Pesanan</h3>
        <p>Apakah kamu yakin ingin menghapus pesanan ini?</p>

        <div class="modal-actions">
            <button type="button" class="btn-cancel">Batal</button>
            <a href="#" class="btn-danger" id="confirmDeleteOrder">Hapus</a>
        </div>
    </div>
</div>

</body>
</html>

<?php
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM orders WHERE id='$id'");
    echo "<script>location.href='admin.php';</script>";
}
?>
