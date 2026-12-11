<?php

$hostname      = "localhost";
$username      = "root";
$password      = "";
$database_name = "db_glam_dkm";

$conn = mysqli_connect($hostname, $username, $password, $database_name);

if (!$conn) {
    die("Koneksi ke basis data db_glam_dkm gagal: " . mysqli_connect_error());
}
?>