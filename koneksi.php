<?php
$host = "localhost";           // tetap localhost, JANGAN diubah
$user = "baoa9551_userdb";     // username MySQL dari cPanel
$pass = "Baosanlor.06";        // password MySQL yang dibuat di cPanel
$db   = "baoa9551_baosanlor";  // nama database lengkap dari cPanel

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>