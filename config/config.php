<?php
$conn = mysqli_connect('localhost', 'root', '', 'dbberita');

if(!$conn) {
    die("Koneksi gagal". mysqli_connect_error());
}
?>