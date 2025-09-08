<html>
    <body>
        <form action="" method="post">
            <input type="text" name="nilai1">
            <br>
            <input type="text" name="nilai2">
            <br>
            <input type="submit" name="kirim" value="kirim">
        </form>
        <?php
            if(isset($_POST['kirim']))
                {
                    $a = $_POST['nilai1'];
                    $b = $_POST['nilai2'];
                    echo $a+$b;
                }
        ?>
    </body>
</html>