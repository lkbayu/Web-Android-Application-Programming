<?php
    include 'kumpulanFungsi.php'
?>
<html>
    <body>
        <form action="" method="post">
            <input type="text" name="nilai1">
            <br>
            <input type="text" name="nilai2">
            <br>
            <input type="submit" name="tambah" value="tambah">
            <input type="submit" name="kurang" value="kurang">
            <input type="submit" name="kali" value="kali">
            <input type="submit" name="bagi" value="bagi">
            <input type="submit" name="deretGanjil" value="deretGanjil">
            <input type="submit" name="deretGenap" value="deretGenap">
        </form>
        <?php

            if(isset($_POST['tambah']))
               echo tambah($_POST['nilai1'],$_POST['nilai2']);

            if(isset($_POST['kurang']))
                echo kurang($_POST['nilai1'],$_POST['nilai2']);

            if(isset($_POST['kali']))
                echo kali($_POST['nilai1'],$_POST['nilai2']); 

            if(isset($_POST['bagi']))
                echo bagi($_POST['nilai1'],$_POST['nilai2']);

            if(isset($_POST['deretGanjil']))
                echo deretGanjil($_POST['nilai1'],$_POST['nilai2']);

            if(isset($_POST['deretGenap']))
                echo deretGenap($_POST['nilai1'],$_POST['nilai2']);
        ?>
    </body>
</html>