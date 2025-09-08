<?php
  error_reporting (0);
  include ("db_koneksi.php");
$response=array();
if(isset($_GET['id'] ) ) {
  $id=$_GET['id'];
  $nama=$_GET['nama'];
  $harga=$_GET['harga'];
  $stock=$_GET['stock'];

  $result = mysqli_query("delete from barang21410100005 where id='$id' "); 
  $row_count = mysqli_affected_rows();
  if ($row_count>0) {
    $response["success"] = 1;
    $response["message"] = "Deleted Sucessfully.";}
else{
  $response["success"] = 0; 
  $response["message"] ="Failed To Delete";
}
echo json_encode ($response);
}
?>
