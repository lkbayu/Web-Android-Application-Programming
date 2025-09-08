<html>
    <body>
        <form action="" method="post">
            <input type="text" name="nilai1">
            <br>
            <input type="submit" name="kirim" value="kirim">
        </form>
        <?php
            if(isset($_POST['kirim']))
                {
                    if($_POST['nilai1']>10)
                        {
                            echo "lebih dari 10";
                        }
                        else
                        {
                            echo "kurang dari sama dengan 10";
                        }
                }
        ?>
    </body>
</html>