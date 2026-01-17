<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
$error   = $_SESSION['error']   ?? "";
$success = $_SESSION['success'] ?? "";
unset($_SESSION['error'], $_SESSION['success']);
if (isset($_POST['simpan'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $pass  = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
    } else {
        mysqli_query($conn, "
            INSERT INTO users (name,email,phone,password,role,created_at)
            VALUES ('$name','$email','$phone','$pass','admin',NOW())
        ");
        $_SESSION['success'] = "Admin baru berhasil ditambahkan";
    }

    header("Location: admin_tambah.php");
    exit;
}
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "
        UPDATE users SET name='$name', phone='$phone'
        WHERE id=$id
    ");

    $_SESSION['success'] = "Data admin berhasil diperbarui";
    header("Location: admin_tambah.php");
    exit;
}
if (isset($_GET['hapus'])) {
    if ($_GET['hapus'] != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id=".$_GET['hapus']);
        $_SESSION['success'] = "Admin berhasil dihapus";
    }
    header("Location: admin_tambah.php");
    exit;
}
$admins = mysqli_query($conn, "
    SELECT id,name,phone,created_at 
    FROM users 
    WHERE role='admin'
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin | Kelola Admin</title>

<link rel="stylesheet" href="../css/admin.css">
<link rel="stylesheet" href="../css/admin_tambah.css?v=4">
<link rel="icon" type="image/png" href="../image/logoo.png">
</head>
<body>

<?php include 'header_admin.php'; ?>

<div class="admin-page admin-grid">
    <div class="admin-form-card">

        <div class="form-header">
            <h2>Tambah Admin Baru</h2>
            <p>Daftarkan admin baru untuk mengelola sistem</p>
        </div>

        <form method="POST">

            <div class="form-group">
                <input type="text" name="name" required>
                <label>Nama Admin</label>
            </div>

            <div class="form-group">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="form-group">
                <input type="text" name="phone" required>
                <label>No HP</label>
            </div>

            <div class="form-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" name="simpan" class="btn-submit">
                Simpan Admin
            </button>
        </form>
    </div>
    <div class="admin-form-card admin-list-card">

        <div class="form-header">
            <h2>Daftar Admin</h2>
            <p>Kelola akun admin sistem</p>
        </div>

        <div class="admin-search">
            <input type="text" id="searchAdmin" placeholder="Cari admin...">
        </div>

        <div class="admin-table" id="adminList">
            <?php while($a = mysqli_fetch_assoc($admins)): ?>
            <form method="POST" class="admin-row">

                <input type="hidden" name="id" value="<?= $a['id'] ?>">

                <div class="admin-info">
                    <input type="text" name="name" value="<?= $a['name'] ?>">
                    <small>Dibuat: <?= date('d M Y', strtotime($a['created_at'])) ?></small>
                </div>

                <div class="admin-info">
                    <input type="text" name="phone" value="<?= $a['phone'] ?>">
                    <small>No HP</small>
                </div>

                <button class="btn-mini" name="update">Update</button>

                <?php if ($a['id'] != $_SESSION['user_id']): ?>
                    <a href="?hapus=<?= $a['id'] ?>" class="btn-delete">✕</a>

                <?php endif; ?>

            </form>
            <?php endwhile; ?>
        </div>

    </div>
</div>
<?php if ($success): ?>
<div id="toast" class="toast toast-success">
    <?= $success ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div id="toast" class="toast toast-error">
    <?= $error ?>
</div>
<?php endif; ?>

<div class="modal-overlay">
    <div class="modal-box">
        <h3>Hapus Admin</h3>
        <p>Apakah kamu yakin ingin menghapus admin ini?</p>

        <div class="modal-actions">
            <button type="button" class="btn-cancel">Batal</button>
            <a href="#" class="btn-danger">Hapus</a>
        </div>
    </div>
</div>

<script src="../js/admin_tambah.js"></script>
</body>
</html>
