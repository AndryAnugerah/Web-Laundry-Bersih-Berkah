<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: riwayat.php");
    exit;
}
$q = mysqli_query($conn,"
    SELECT 
        o.*,
        u.name,
        u.email,
        u.phone,

        p.payment_method_name,
        p.bank_name,
        p.payment_status,
        p.payment_date

    FROM orders o
    JOIN users u 
        ON o.user_id = u.id
    LEFT JOIN payments p 
        ON p.order_id = o.id

    WHERE o.id = '$id'
    LIMIT 1
");

if (!$q || mysqli_num_rows($q) === 0) {
    echo 'Invoice tidak ditemukan';
    exit;
}

$data = mysqli_fetch_assoc($q);
$status = ($data['approval_status'] === 'approved') ? 'PAID' : 'UNPAID';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice Laundry Sepatu Berkah #<?= $data['id']; ?></title>
<link rel="stylesheet" href="../css/invoice.css">
<link rel="icon" type="image/png" href="../image/logoo.png">
</head>
<body>

<section class="invoice">

<div class="watermark <?= strtolower($status); ?>">
    <?= $status; ?>
</div>

<div class="invoice-header">
    <img src="../image/logoo.png">
    <div>
        <h1>Laundry Sepatu Berkah</h1>
        <p>Sneaker Cleaning & Treatment</p>
    </div>
</div>

<div class="invoice-status">
    <h2>Invoice Pesanan</h2>
    <p><?= $status === 'PAID' ? 'Transaksi Berhasil' : 'Belum Dibayar'; ?></p>
</div>

<div class="invoice-card">

<p><strong>Kode Pesanan</strong><span>#<?= $data['id']; ?></span></p>
<p><strong>Tanggal</strong><span><?= date('d M Y', strtotime($data['created_at'])); ?></span></p>
<hr>

<p><strong>Nama</strong><span><?= htmlspecialchars($data['name']); ?></span></p>
<p><strong>Email</strong><span><?= htmlspecialchars($data['email']); ?></span></p>
<p><strong>No HP</strong><span><?= htmlspecialchars($data['phone']); ?></span></p>
<hr>

<p><strong>Jenis Sepatu</strong>
   <span><?= htmlspecialchars($data['shoe_type_name']); ?></span>
</p>

<p><strong>Layanan</strong>
   <span><?= htmlspecialchars($data['service_type_name']); ?></span>
</p>

<p><strong>Metode Pembayaran</strong>
   <span>
        <?= $data['payment_method_name']
            ? strtoupper($data['payment_method_name'])
            : 'Belum Dipilih'; ?>
   </span>
</p>

<?php if (!empty($data['bank_name'])): ?>
<p><strong>Bank</strong>
   <span><?= htmlspecialchars($data['bank_name']); ?></span>
</p>
<?php endif; ?>

<p><strong>Status Pembayaran</strong>
   <span>
        <?= $data['payment_status']
            ? strtoupper($data['payment_status'])
            : 'BELUM BAYAR'; ?>
   </span>
</p>

<p><strong>Catatan</strong>
   <span>
        <?= !empty($data['catatan'])
            ? htmlspecialchars($data['catatan'])
            : '-'; ?>
   </span>
</p>

<hr>

<h3>Total Pembayaran</h3>
<h1>Rp <?= number_format($data['total_price'],0,',','.'); ?></h1>

</div>

<div class="invoice-actions">
    <button onclick="window.print()" class="btn green">Cetak</button>
    <a href="invoice_pdf.php?id=<?= $data['id']; ?>" class="btn blue">
        PDF
    </a>
</div>

</section>

</body>
</html>
