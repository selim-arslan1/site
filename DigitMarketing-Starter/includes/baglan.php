<?php
$baglanti = mysqli_connect("localhost", "root", "", "portfolyo");

if (!$baglanti) {
    die("Veritabanı bağlantı hatası: " . mysqli_connect_error());
}

mysqli_set_charset($baglanti, "utf8mb4");
?>
