<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "baharproje";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Veritabanı bağlantı hatası!");
}

?>