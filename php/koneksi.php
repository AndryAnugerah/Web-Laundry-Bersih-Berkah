<?php
$host     = "localhost";
$user     = "root"; 
$password = "";       
$db       = "laundry_sepatu";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
