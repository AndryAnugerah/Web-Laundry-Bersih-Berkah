<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<header class="navbar">
    <div class="nav-left">
        <img src="../image/logoo.png" alt="Logo">
        <span>Laundry Sepatu Berkah</span>
    </div>

    <nav class="nav-right">
        <a href="home.php">Home</a>
        <a href="admin.php">Kelola Pesanan</a>
        <a href="admin_tambah.php">Tambah Admin</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </nav>
</header>
