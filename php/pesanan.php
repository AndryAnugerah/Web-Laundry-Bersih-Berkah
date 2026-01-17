    <?php
    session_start();
    include 'koneksi.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
    if (isset($_POST['submit_order'])) {

        $user_id        = $_SESSION['user_id'];
        $shoe_type_id   = $_POST['shoe_type_id'];
        $service_type   = $_POST['service_type'];
        $pickup_address = $_POST['pickup_address'] ?? '';
        $contact_phone  = $_POST['contact_phone'] ?? '';
        $catatan        = $_POST['catatan'] ?? '';
        $payment_method = $_POST['payment_method'] ?? null;
        $bank_name = $_POST['bank_name'] ?? null;

        if (!$payment_method) {
            die('Metode pembayaran belum dipilih');
        }

        if ($payment_method === 'transfer' && empty($bank_name)) {
            die('Silakan pilih bank untuk metode Transfer');
        }

        $shoe = mysqli_fetch_assoc(
            mysqli_query($conn, "SELECT type_name FROM shoe_types WHERE id='$shoe_type_id'")
        );
        $shoe_type_name = $shoe['type_name'];

        $priceRow = mysqli_fetch_assoc(
            mysqli_query($conn, "
                SELECT price 
                FROM service_prices 
                WHERE shoe_type_id='$shoe_type_id'
                AND service_type='$service_type'
            ")
        );
        $total_price = $priceRow['price'];

        $order_status    = 'Menunggu Pembayaran';
        $approval_status = 'Pending';

        mysqli_query($conn, "
            INSERT INTO orders
            (
                user_id,
                shoe_type_name,
                service_type_name,
                pickup_address,
                contact_phone,
                catatan,
                total_price,
                order_status,
                approval_status,
                created_at
            )
            VALUES
            (
                '$user_id',
                '$shoe_type_name',
                '$service_type',
                '$pickup_address',
                '$contact_phone',
                '$catatan',
                '$total_price',
                '$order_status',
                '$approval_status',
                NOW()
            )
        ");

        $order_id = mysqli_insert_id($conn);

        mysqli_query($conn, "
            INSERT INTO payments
            (
                order_id,
                payment_method_name,
                bank_name,
                payment_status,
                payment_date
            )
            VALUES
            (
                '$order_id',
                '$payment_method',
                ".($bank_name ? "'$bank_name'" : "NULL").",
                'pending',
                NOW()
            )
        ");

        header("Location: riwayat.php");
        exit;
    }
    $shoe_types    = mysqli_query($conn, "SELECT * FROM shoe_types");
    $service_types = mysqli_query($conn, "SELECT DISTINCT service_type FROM service_prices");
    $banks         = mysqli_query($conn, "SELECT * FROM banks");
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <title>Pesanan Laundry Sepatu</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/pesanann.css">
    <link rel="icon" type="image/png" href="../image/logoo.png">
    </head>
    <body>

    <?php include 'header.php'; ?>

    <form method="POST" action="pesanan.php" id="orderForm">

    <div class="order-container">
        <div class="order-left">
            <h2>Data Pelanggan</h2>

            <label>Nama</label>
            <input type="text" placeholder="Nama lengkap">

            <label>Alamat</label>
            <textarea name="pickup_address" placeholder="Alamat lengkap"></textarea>

            <label>No. Telepon</label>
            <input type="text" name="contact_phone" placeholder="08xxxxxxxxxx">

            <label>Catatan</label>
            <textarea name="catatan" placeholder="Catatan tambahan"></textarea>
        </div>
        <div class="order-right">
            <h2>Detail Pesanan</h2>

            <label>Tipe Sepatu</label>
            <div class="option-group" id="shoeButtons">
                <?php mysqli_data_seek($shoe_types, 0); ?>
                <?php while($s = mysqli_fetch_assoc($shoe_types)): ?>
                    <button type="button"
                            class="option-btn"
                            data-value="<?= $s['id'] ?>">
                        <?= $s['type_name'] ?>
                    </button>
                <?php endwhile; ?>
            </div>

            <select name="shoe_type_id" id="shoeSelect" required>
                <option value="">-- Pilih Sepatu --</option>
                <?php mysqli_data_seek($shoe_types, 0); ?>
                <?php while($s = mysqli_fetch_assoc($shoe_types)): ?>
                    <option value="<?= $s['id'] ?>">
                        <?= $s['type_name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Tipe Jasa</label>
            <div class="option-group" id="serviceButtons">
                <?php mysqli_data_seek($service_types, 0); ?>
                <?php while($sv = mysqli_fetch_assoc($service_types)): ?>
                    <button type="button"
                            class="option-btn"
                            data-value="<?= $sv['service_type'] ?>">
                        <?= $sv['service_type'] ?>
                    </button>
                <?php endwhile; ?>
            </div>

            <select name="service_type" id="serviceSelect" required>
                <option value="">-- Pilih Jasa --</option>
                <?php mysqli_data_seek($service_types, 0); ?>
                <?php while($sv = mysqli_fetch_assoc($service_types)): ?>
                    <option value="<?= $sv['service_type'] ?>">
                        <?= $sv['service_type'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="hidden" name="payment_method" id="paymentMethod">
            <input type="hidden" name="bank_name" id="bankName">

            <label>Metode Pembayaran</label>
            <div class="payment-options">
                <button type="button" class="payment-btn" data-method="transfer">Transfer Bank</button>
                <button type="button" class="payment-btn" data-method="qris">QRIS</button>
                <button type="button" class="payment-btn" data-method="cod">Bayar di Tempat</button>
            </div>

            <div class="bank-options" id="bankOptions">
                <?php while($b = mysqli_fetch_assoc($banks)): ?>
                    <button type="button"
                            class="bank-btn"
                            data-name="<?= $b['bank_name'] ?>"
                            data-number="<?= $b['account_number'] ?>"
                            data-holder="<?= $b['account_holder'] ?>">
                        <img src="../image/<?= strtolower($b['bank_name']) ?>.png">
                        <?= $b['bank_name'] ?>
                    </button>
                <?php endwhile; ?>
            </div>
        </div>

    </div>
    <div class="order-summary-wrapper">
        <div class="order-summary">
            <p>total yang harus di bayarkan :</p>
            <h3 id="totalPrice">Rp. </h3>
            <button type="submit"
                    name="submit_order"
                    class="submit-btn">
                Buat Pesanan
            </button>
        </div>
    </div>

    </form>
    <div class="modal" id="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="modal-body"></div>
        </div>
    </div>
    <div class="popup-overlay" id="alertPopup">
        <div class="popup-box">
            <h3 id="alertTitle">Perhatian</h3>
            <p id="alertMessage">Pesan alert</p>

            <div class="popup-actions">
                <button class="btn-danger" id="alertOk">OK</button>
            </div>
        </div>
    </div>

    <script src="../js/pesanan.js?v=1"></script>

    </body>
    </html>
