<?php
include '../php/koneksi.php';

$error   = "";
$success = "";

if (isset($_POST['register'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

    if (mysqli_num_rows($cek) > 0) {

        $error = "Email sudah terdaftar!";

    } else {

        $insert = mysqli_query($conn, "
            INSERT INTO users 
            (name, email, phone, password, role, created_at)
            VALUES
            ('$name', '$email', '$phone', '$password', 'user', NOW())
        ");

        if ($insert) {
            $success = "Registrasi berhasil, silakan login";
        } else {
            $error = "Registrasi gagal, silakan coba lagi";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register | Laundry Sepatu Berkah</title>

<link rel="stylesheet" href="../css/auth.css">
<link rel="icon" type="image/png" href="../image/logoo.png">
</head>
<body>

<div class="auth-container">

    <div class="auth-left">
        <h2>ACCOUNT</h2>
        <p>Buat akun baru Laundry Sepatu Berkah</p>
        <?php if ($error): ?>
        <div class="popup-overlay">
            <div class="popup-box">
                <h3>Registrasi Gagal</h3>
                <p><?= htmlspecialchars($error) ?></p>
                <a href="register.php" class="popup-btn">OK</a>
            </div>
        </div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="popup-overlay">
            <div class="popup-box">
                <h3>Registrasi Berhasil</h3>
                <p><?= htmlspecialchars($success) ?></p>
                <a href="login.php" class="popup-btn">Login</a>
            </div>
        </div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="No HP" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="register">CREATE ACCOUNT</button>
        </form>

        <span>Sudah punya akun? <a href="login.php">Login</a></span>
    </div>

    <div class="auth-right">
        <a href="../php/index.php" class="back">🏠 BACK TO HOME</a>

        <h1>WELCOME TO <span>Laundry Sepatu Berkah</span></h1>
        <p>Percayakan sepatu kesayangan Anda kepada Laundry Sepatu Berkah.</p>

        <img src="../image/register.png" alt="Laundry Sepatu">
    </div>

</div>

</body>
</html>
