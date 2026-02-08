<?php
$conn = mysqli_connect("localhost", "root", "", "aku-sehat");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>