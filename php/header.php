<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? 'guest';
?>

<header class="navbar" id="mainHeader">
    <div class="logo">
        <img src="../image/logoo.png" alt="Logo">
        <span>Laundry Sepatu Berkah</span>
    </div>

    <nav class="nav-menu">
        <?php if ($role === 'admin'): ?>
            <a href="home.php">Home</a>
            <a href="admin.php">Kelola Pesanan</a>
            <a href="admin_tambah.php">Tambah Admin</a>
            <a href="logout.php" class="nav-btn logout">Logout</a>

        <?php else: ?>
            <a href="home.php">Home</a>
            <a href="pesanan.php">Order</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="riwayat.php">Riwayat Pesanan</a>
                <a href="logout.php" class="nav-btn logout">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-btn login">Login</a>
            <?php endif; ?>
        <?php endif; ?>
    </nav>
</header>
<script src="../js/header.js" defer></script>
