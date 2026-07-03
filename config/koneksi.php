<?php
$host = "localhost";
$user = "root";
$pass = "";
<<<<<<< HEAD
$db   = "sensus_ekonomi";
=======
$db   = "jadwal_siswa";
>>>>>>> 5a7546a8a5f70faf6b01916a05bd75848136ee9f

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>