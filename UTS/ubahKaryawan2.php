<?php
include 'koneksi.php';
   $id_karyawan= $_POST['id_karyawan'] ;
   $nama_karyawan= $_POST['nama_karyawan'] ;
   $jabatan= $_POST['jabatan'] ;
   $email=$_POST['email'] ;
   $alamat= $_POST['alamat'] ; 
   $alamat2= $_POST['alamat2'] ;  
 
$sql = "update karyawan set nama_karyawan ='$nama_karyawan',jabatan = '$jabatan',
telepon= '$email', email = '$alamat' where id_karyawan='$id_karyawan'";

mysqli_query($conn,$sql);

?>