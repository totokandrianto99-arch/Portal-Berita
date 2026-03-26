<?php
include '../../includes/auth.php';
include '../../config/config.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM kategori WHERE id='$id'");
header("Location: index.php");
exit;
