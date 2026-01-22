<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn, "UPDATE aspirasi SET status='$status' WHERE id='$id'");
header("location:dashboard.php");
?>
