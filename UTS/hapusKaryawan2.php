<?php
include 'koneksi.php';

$kodebr=$_POST['kodebr'];
$sql = "delete from  karyawan2 where kd_karyawan ='".$kodebr."'";
mysqli_query($conn,$sql);
