<?php
    function tambah($x,$y)
    {
        return $x+$y;
    }
    function kali($x,$y)
    {
        return $x*$y;
    }
    function kurang($x,$y)
    {
        return $x-$y;
    }
    function bagi($x,$y)
    {
        return $x/$y;
    }
    function deretGanjil($x,$y)
    {
         for ($i = $_POST['nilai1']; $i <= $_POST['nilai2']; $i++) {
            if($i % 2 == 1){
                echo $i . " ";
            }
        }
    }
    function deretGenap($x,$y)
    {
         for ($i = $_POST['nilai1']; $i <= $_POST['nilai2']; $i++) {
            if($i % 2 == 0){
                echo $i . " ";
            }
        }
    }
    
?>