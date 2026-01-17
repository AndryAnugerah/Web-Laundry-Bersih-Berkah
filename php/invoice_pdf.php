<?php
ob_start();
require '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    exit('ID invoice tidak ditemukan');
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
    JOIN users u ON o.user_id = u.id
    LEFT JOIN payments p ON p.order_id = o.id
    WHERE o.id = '$id'
    LIMIT 1
");

$d = mysqli_fetch_assoc($q);
if (!$d) {
    exit('Data tidak ditemukan');
}
$statusText  = ($d['approval_status'] === 'approved') ? 'PAID' : 'UNPAID';
$statusLabel = ($d['approval_status'] === 'approved') ? 'Sudah Dibayar' : 'Belum Dibayar';
$tanggal     = date('d M Y', strtotime($d['created_at']));
$totalHarga  = number_format($d['total_price'],0,',','.');

$paymentMethod = !empty($d['payment_method_name']) ? strtoupper($d['payment_method_name']) : '-';
$bankName      = !empty($d['bank_name']) ? htmlspecialchars($d['bank_name']) : '-';
$paymentStatus = !empty($d['payment_status']) ? strtoupper($d['payment_status']) : 'PENDING';
$catatan       = !empty($d['catatan']) ? htmlspecialchars($d['catatan']) : '-';
$html = "
<!DOCTYPE html>
<html lang='id'>
<head>
<meta charset='UTF-8'>
<style>
body{font-family:DejaVu Sans;font-size:12px;color:#333}
.container{border-top:4px solid #0b5ed7;padding-top:14px}
.header h1{margin:0;color:#0b5ed7}
.header p{margin:2px 0 0;font-size:11px;color:#666}
.title{font-size:16px;font-weight:bold;margin-top:12px}
.status{font-size:12px;margin-bottom:10px}
.divider{border-top:2px solid #0b5ed7;margin:12px 0}
table{width:100%;border-collapse:collapse}
td{padding:6px 0}
.label{font-weight:bold;width:35%}
.value{text-align:right}
.total{text-align:center;margin-top:18px}
.total h2{color:#0b5ed7;margin:6px 0 0}
.watermark{
    position:fixed;
    top:45%;
    left:50%;
    transform:translate(-50%,-50%) rotate(-30deg);
    font-size:80px;
    opacity:0.08;
    color:".($statusText === 'PAID' ? 'green' : 'red').";
}
</style>
</head>
<body>

<div class='watermark'>$statusText</div>

<div class='container'>
    <div class='header'>
        <h1>Laundry Sepatu Berkah</h1>
        <p>Sneaker Cleaning & Treatment</p>
    </div>

    <div class='title'>Invoice Pesanan</div>
    <div class='status'>$statusLabel</div>

    <div class='divider'></div>

    <table>
        <tr><td class='label'>Kode Pesanan</td><td class='value'>#$d[id]</td></tr>
        <tr><td class='label'>Tanggal</td><td class='value'>$tanggal</td></tr>
    </table>

    <table>
        <tr><td class='label'>Nama</td><td class='value'>$d[name]</td></tr>
        <tr><td class='label'>Email</td><td class='value'>$d[email]</td></tr>
        <tr><td class='label'>No HP</td><td class='value'>$d[phone]</td></tr>
    </table>

    <table>
        <tr><td class='label'>Layanan</td><td class='value'>$d[service_type_name]</td></tr>
        <tr><td class='label'>Metode Pembayaran</td><td class='value'>$paymentMethod</td></tr>
        <tr><td class='label'>Bank</td><td class='value'>$bankName</td></tr>
        <tr><td class='label'>Status Pembayaran</td><td class='value'>$paymentStatus</td></tr>
        <tr><td class='label'>Catatan</td><td class='value'>$catatan</td></tr>
    </table>

    <div class='total'>
        <span>Total Pembayaran</span>
        <h2>Rp $totalHarga</h2>
    </div>
</div>

</body>
</html>
";
$options = new Options();
$options->set('isRemoteEnabled', true);

$pdf = new Dompdf($options);
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'portrait');
$pdf->render();

ob_end_clean();
$pdf->stream("invoice-$d[id].pdf", ["Attachment" => true]);
exit;
