<?php
$myobj = new stdClass();
$myobj->kode = $_GET['kode'];
$myobj->nama = $_GET['nama'];
$myobj->satuan = $_GET['satuan'];
$myJSON = json_encode($myobj);
echo $myJSON;
?>