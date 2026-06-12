<?php
    $s=0;
    if (isset($_POST["valor"])) {
        if ($_POST["valor"]>150){
            $s=$_POST["valor"]-$_POST["valor"]*0.15;
        }
        else{
           $s=$_POST["valor"]-$_POST["valor"]*0.05; 
        }
        echo "valor final: ".$s;
    }
?>