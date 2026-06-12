<?php
$s=0;
if (isset($_POST["n1"]) and isset($_POST["n2"])) {
    $n1=$_POST["n1"];
    $n2=$_POST["n2"];
    for($i= $n1;$i<=$n2;$i++){
    $s+=$i;
    }
    echo $s;
}
else{
    echo "digite um valor valido";
}

?>