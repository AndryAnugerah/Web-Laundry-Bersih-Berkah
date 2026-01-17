<?php
session_start();
include '../php/koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);
        if ($pass === $user['password']) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['login_message'] = 'Selamat datang, ' . $user['name'] . ' 👋';
            header("Location: index.php");
            exit;

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak terdaftar!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Laundry Sepatu Berkah</title>
<link rel="stylesheet" href="../css/auth.css">
<link rel="icon" type="image/png" href="../image/logoo.png">
</head>
<body>
<?php if ($error): ?>
<div class="popup-overlay">
    <div class="popup-box">
        <h3>Login Gagal</h3>
        <p><?= htmlspecialchars($error) ?></p>
        <a href="login.php" class="popup-btn">OK</a>
    </div>
</div>
<?php endif; ?>

<div class="auth-container">

    <div class="auth-left">
        <h2>ACCOUNT</h2>
        <p>Login untuk melanjutkan layanan laundry sepatu</p>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">LOGIN</button>
        </form>

        <span class="footer-text">
            Belum punya akun? <a href="register.php">Register</a>
        </span>
    </div>

    <div class="auth-right">
        <a href="../php/index.php" class="back">🏠 BACK TO HOME</a>
        <h1>WELCOME TO <span>Laundry Sepatu Berkah</span></h1>
        <p>Laundry Sepatu Berkah adalah layanan profesional pencucian dan perawatan sepatu.</p>
        <img src="../image/login.png" alt="Laundry Sepatu">
    </div>

</div>

</body>
</html>
