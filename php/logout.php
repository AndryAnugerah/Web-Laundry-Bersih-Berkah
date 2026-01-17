<?php
session_start();

$_SESSION['logout_message'] = "Anda berhasil logout. Sampai jumpa kembali 👋";

session_unset();
session_destroy();

session_start();
$_SESSION['logout_message'] = "Anda berhasil logout. Sampai jumpa kembali 👋";

header("Location: ../php/home.php");
exit;
