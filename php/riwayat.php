<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$keyword = $_GET['q'] ?? '';
$keywordSql = '';

if ($keyword !== '') {
    $safe = mysqli_real_escape_string($conn, $keyword);
    $keywordSql = "
        AND (
            o.id LIKE '%$safe%' OR
            o.service_type_name LIKE '%$safe%' OR
            o.catatan LIKE '%$safe%' OR
            o.admin_note LIKE '%$safe%'
        )
    ";
}
$query = mysqli_query($conn, "
    SELECT 
        o.id,
        o.service_type_name,
        o.catatan,
        o.admin_note,
        o.total_price,
        o.created_at,
        o.approval_status,
        o.process_status,

        p.payment_method_name,
        COALESCE(p.payment_status, 'pending') AS payment_status

    FROM orders o
    LEFT JOIN payments p 
        ON p.order_id = o.id
    WHERE o.user_id = '$user_id'
    $keywordSql
    ORDER BY o.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pesanan</title>
<link rel="stylesheet" href="../css/header.css">
<link rel="stylesheet" href="../css/riwayatt.css">
<link rel="icon" type="image/png" href="../image/logoo.png">
</head>
<body>

<?php include 'header.php'; ?>

<section class="riwayat">
    <h2>Riwayat Pesanan</h2>
    <form class="riwayat-search" onsubmit="return false;">
        <input 
            type="text"
            id="searchRiwayat"
            placeholder="Cari transaksi..."
            autocomplete="off"
        >
    </form>



    <div class="card">
    <table>
        <thead>
        <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Layanan</th>
            <th>Catatan</th>
            <th>Catatan Admin</th>
            <th>Pembayaran</th>
            <th>Total</th>
            <th>Status</th>
            <th>Invoice</th>
        </tr>
        </thead>
        <tbody>

        <?php if (mysqli_num_rows($query) === 0): ?>
            <tr>
                <td colspan="9" style="text-align:center; padding:30px; color:#64748b">
                    Tidak ada riwayat yang cocok
                </td>
            </tr>
        <?php endif; ?>

        <?php while($row = mysqli_fetch_assoc($query)): ?>

        <?php
            $approval = $row['approval_status'];
            $process  = $row['process_status'];

            if ($approval === 'pending') {
                $statusLabel = 'Menunggu Konfirmasi';
                $statusClass = 'pending';
            }
            elseif ($approval === 'rejected') {
                $statusLabel = 'Ditolak';
                $statusClass = 'rejected';
            }
            else { 
                if ($process === 'pickup') {
                    $statusLabel = 'Menunggu Pickup';
                    $statusClass = 'pickup';
                }
                elseif ($process === 'proses') {
                    $statusLabel = 'Sedang Diproses';
                    $statusClass = 'proses';
                }
                elseif ($process === 'selesai') {
                    $statusLabel = 'Selesai';
                    $statusClass = 'selesai';
                } else {
                    $statusLabel = 'Diproses';
                    $statusClass = 'proses';
                }
            }
        ?>

        <tr>
            <td>#<?= $row['id']; ?></td>

            <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>

            <td><?= htmlspecialchars($row['service_type_name']); ?></td>

            <td>
                <?= $row['catatan']
                    ? htmlspecialchars($row['catatan'])
                    : '<em>-</em>'; ?>
            </td>

            <td>
                <?= $row['admin_note']
                    ? htmlspecialchars($row['admin_note'])
                    : '<em>-</em>'; ?>
            </td>

            <td>
                <?= $row['payment_method_name']
                    ? strtoupper($row['payment_method_name'])
                    : '<em>Belum bayar</em>'; ?>
            </td>

            <td>
                Rp <?= number_format($row['total_price'],0,',','.'); ?>
            </td>

            <td>
                <span class="status <?= $statusClass ?>">
                    <?= $statusLabel ?>
                </span>
            </td>

            <td>
                <a href="invoice.php?id=<?= $row['id']; ?>" class="btn-invoice">
                    Lihat Invoice
                </a>
            </td>
        </tr>

        <?php endwhile; ?>

        </tbody>
    </table>
    </div>
</section>
<script src="../js/riwayat.js" defer></script>

</body>
</html>
