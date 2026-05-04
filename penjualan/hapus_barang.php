<?php
include 'koneksi.php';
mysqli_query($conn, "DELETE FROM master_barang WHERE kode_barang='$_GET[kode]'");
header("location:master_barang.php");
