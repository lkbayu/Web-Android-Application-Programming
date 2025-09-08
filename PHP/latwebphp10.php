<html>
    <body>
        <form action="" method="post">
            <input type="text" name="nilaiakhir">
            <br>
            <input type="submit" name="kirim" value="kirim">
        </form> 
        <?php
            if(isset($_POST['kirim']))
                {
                   $x=array("php","css","js","html");
                   echo $x[0];
                   echo "<br>";
                   echo $x[1];
                   echo "<br>";
                   print_r($x);
                   echo "<br>";
                   foreach($x as $isi)
                   {
                    echo $isi;
                    echo "<br>";
                   }
                }
        ?>
    </body>
</html>