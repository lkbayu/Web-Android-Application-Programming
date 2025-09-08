<?php
include 'latwebphp13.php';

$sql = "select * from barang";
$hasil = mysqli_query($conn,$sql);
//cek akses table
print_r($hasil);
echo '<a href="latwebphp15.php"><button>+</button></a>'
echo '<table border="1">';
echo '<tr><th>kode</th><th>nama</th><th>satuan</th>
<th>H Beli</th><th>H Jual</th></tr>';
if(mysqli_num_rows($hasil)>0)
{
    while($isimysqli_fetch_assoc($hasil))
    {
        echo '<tr><td>';
        echo $isi["kodebr"];
        echo '</td><td>';
        echo $isi["namabr"];
        echo '</td><td>';
        echo $isi["satuan"];
        echo '</td><td>';
        echo $isi["hargabeli"];
        echo '</td><td>';
        echo $isi["hargajual"];
        echo "<br>";
    }
}