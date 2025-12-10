<?php
$host = "localhost";
$user = "root";
$pass = "Maleka_0809";
$nama_db = "db_sekolah"; // Nama database yang kita buat tadi

$koneksi = mysqli_connect($host, $user, $pass, $nama_db);

if(!$koneksi){
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>