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
                    $x=1;
                    while($x<= $_POST['nilaiakhir'])
                    {
                        echo 'nilai : '.$x.' <br>';
                        echo "nilai : $x <br>";
                        $x++;
                    }

                    $y=1;
                    do{
                        echo 'nilai : '.$y.' <br>';
                        echo "nilai : $y <br>";
                        $y++;
                    } while ($y<= $_POST['nilaiakhir']);
                }
        ?>
    </body>
</html>