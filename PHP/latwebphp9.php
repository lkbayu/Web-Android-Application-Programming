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
                    $a=$_POST["nilaiakhir"];
                    for($x=0;$x<=$a;$x++)
                    {
                        echo "Nilai $x <br>";
                    }
                }
        ?>
    </body>
</html>