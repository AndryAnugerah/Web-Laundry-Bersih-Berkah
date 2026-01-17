<?php
session_start();
$logout_message = $_SESSION['logout_message'] ?? '';
$login_message  = $_SESSION['login_message']  ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Sepatu Berkah</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/home.css">
    <link rel="stylesheet" href="../css/footerr.css">
    <link rel="icon" type="image/png" href="../image/logoo.png">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<video autoplay muted loop playsinline class="bg-video">
    <source src="../image/video.mp4" type="video/mp4">
    Browser Anda tidak mendukung video.
</video>
<?php include 'header.php'; ?>
<?php if ($login_message): ?>
<div class="logout-alert">
    <div class="alert-icon">✔</div>
    <div class="alert-text">
        <strong>Login Berhasil</strong>
        <p><?= htmlspecialchars($login_message); ?></p>
    </div>
</div>
<?php unset($_SESSION['login_message']); endif; ?>
<?php if ($logout_message): ?>
<div class="logout-alert">
    <div class="alert-icon">✔</div>
    <div class="alert-text">
        <strong>Logout Berhasil</strong>
        <p><?= htmlspecialchars($logout_message); ?></p>
    </div>
</div>
<?php unset($_SESSION['logout_message']); endif; ?>
<section class="hero">
    <div class="hero-content">
        <h1>Laundry Sepatu Berkah</h1>
        <p>
            Sepatu kotor? Bau? Kusam?<br>
            Serahkan pada kami. Kami rawat sepatu Anda agar kembali bersih,
            wangi, dan nyaman digunakan.
        </p>
        <a href="pesanan.php" class="btn btn-cta">Pesan Sekarang</a>
    </div>
</section>
<section class="dark-wrapper">
    <section class="block">
        <h2>Kenapa Memilih Kami</h2>

        <div class="feature-slider">
            <div class="slider-track">

                <div class="feature-card">
                    <h3>Profesional</h3>
                    <p>
                        Ditangani oleh tenaga berpengalaman yang memahami karakter setiap jenis sepatu, <br> 
                        kami menggunakan metode pencucian khusus yang aman, detail, dan disesuaikan dengan bahan. 
                        Hasilnya, sepatu Anda bersih maksimal tanpa merusak tekstur, warna, maupun bentuk aslinya.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Cepat</h3>
                    <p>
                        Proses pengerjaan dilakukan secara efisien dan terstruktur, <br>
                        sehingga sepatu dapat selesai tepat waktu sesuai estimasi yang diberikan, tanpa mengurangi kualitas hasil pencucian.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Aman</h3>
                    <p>
                        Setiap sepatu mendapatkan perawatan yang disesuaikan dengan jenis dan bahannya, <br> 
                        sehingga proses pembersihan dilakukan dengan teknik dan produk yang tepat untuk menjaga kualitas,<br>
                         warna, dan bentuk sepatu tetap optimal.
                    </p>
                </div>

            </div>

            <div class="slider-controls">
                <button class="prev">‹</button>
                <button class="next">›</button>
            </div>
        </div>
    </section>
    <section class="block about">
        <h2>Tentang Laundry Sepatu Berkah</h2>

        <p>
            Laundry Sepatu Berkah adalah layanan jasa perawatan dan pencucian sepatu yang hadir dengan 
            komitmen untuk memberikan hasil terbaik melalui proses yang aman, terukur, dan profesional. 
            Kami memahami bahwa setiap sepatu memiliki karakter, bahan, dan nilai yang berbeda, sehingga 
            tidak dapat diperlakukan dengan cara yang sama. <br> <br>

            Oleh karena itu, setiap proses perawatan dilakukan oleh tenaga berpengalaman yang memahami teknik 
            pencucian dan perawatan sesuai dengan jenis serta kondisi sepatu. Metode yang digunakan telah disesuaikan 
            untuk menjaga kebersihan maksimal tanpa merusak bahan, warna, maupun bentuk sepatu. <br> <br>

            Selain mengutamakan kualitas hasil, kami juga berkomitmen terhadap ketepatan waktu pengerjaan. 
            Dengan alur kerja yang terstruktur dan estimasi yang jelas, pelanggan mendapatkan kepastian kapan 
            sepatu dapat digunakan kembali tanpa harus menunggu dalam ketidakpastian. <br><br>

            Bagi kami, mencuci sepatu bukan sekadar membersihkan, melainkan merawat agar sepatu tetap 
            nyaman digunakan, tampak terawat, dan memiliki usia pakai yang lebih panjang. Kepercayaan 
            pelanggan adalah prioritas utama, dan setiap sepatu yang ditangani diperlakukan dengan penuh 
            tanggung jawab serta perhatian terhadap detail. <br><br>

            Dengan mengedepankan profesionalisme, keamanan, dan kepuasan pelanggan, Laundry Sepatu Berkah 
            terus berupaya menjadi solusi perawatan sepatu yang dapat diandalkan.
        </p>

        <h3>Layanan Kami</h3>
        <ul class="services">
            <li>Cuci Sepatu Reguler (Fast Cleaning)</li>
            <li>Pembersihan Menyeluruh (Deep Cleaning)</li>
            <li>Cat Ulang (Repaint)</li>
        </ul>
    </section>
    <section class="block">
        <h2>Keuntungan Menggunakan Jasa Kami</h2>

        <div class="feature-slider">
            <div class="slider-track">

                <div class="feature-card">
                    <h3>Hemat Waktu</h3>
                    <p>
                        Tidak perlu repot mencuci sepatu sendiri, kami siap menanganinya dengan aman dan profesional.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Hasil Maksimal</h3>
                    <p>
                        Dibersihkan langsung oleh tenaga profesional berpengalaman yang memahami perawatan sepatu dengan tepat.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Sepatu Lebih Awet</h3>
                    <p>
                        Perawatan yang tepat membantu menjaga kualitas dan keawetan bahan sepatu.
                    </p>
                </div>

            </div>

            <div class="slider-controls">
                <button class="prev">‹</button>
                <button class="next">›</button>
            </div>
        </div>

        <p class="closing">
            Kepuasan pelanggan adalah prioritas utama kami.
        </p>
    </section>
    <section class="block">
        <h2>Kami Merawat, Bukan Sekadar Mencuci</h2>
        <p>
        Setiap sepatu memiliki karakter, bahan, dan kondisi yang berbeda, sehingga membutuhkan perlakuan 
        yang tepat dan tidak bisa disamakan satu dengan lainnya. Karena itu, kami menerapkan metode perawatan 
        yang aman dan terukur, disesuaikan dengan jenis sepatu untuk memastikan kebersihan maksimal tanpa merusak 
        struktur maupun kualitas bahan. <br><br>

        Dengan ditangani oleh tenaga profesional berpengalaman, setiap proses perawatan dilakukan secara teliti dan 
        bertanggung jawab, sehingga sepatu Anda tidak hanya terlihat lebih bersih, tetapi juga tetap nyaman digunakan 
        dan memiliki daya tahan yang lebih lama.
        </p>
    </section>

</section>
<?php include 'footer.php'; ?>
<script src="../js/home.js"></script>
</body>
</html>
