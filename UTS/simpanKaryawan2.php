<?php
include 'koneksi.php';
$kodebr= $_POST['kodebr'] ;
$namabr= $_POST['namabr'] ;
$satuan= $_POST['satuan'] ;
$hargabeli=$_POST['hargabeli'] ;
$hargajual= $_POST['hargajual'] ;  
$password= $_POST['password'] ;  
$sql = "insert into karyawan2 values('$kodebr','$namabr','$satuan','$hargabeli','$hargajual','$password')" ;
mysqli_query($conn,$sql);
?>