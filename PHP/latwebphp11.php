<html>
    <body>
<form action="" method="post">
<input type="text" name="nilaiakhir">
<br>
<input type="submit" name="kirim" value="kirim">
</form>
<?php
//procedure
function tampil()
{
    echo "procedure di php";
}
//procedure dengan parameter
function kelipatan($x)
{
    echo 2*$x;
}
//fungsi
function kelipatan($y)
{
    $a=$y^2;
    return $a;
}
if(isset($_POST['kirim']))
{
    tampil();
    echo"<br>";
    kelipatan($_POST)['nilai']);
    echo "<br>";
    echo pangkat($_POST)['nilai']);
}

?>
</body>
</html>