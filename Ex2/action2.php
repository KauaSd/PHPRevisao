<?php
$numero = (int)$_POST['numero'];

if ($numero < 12)
    echo "<p> O nadador pertence a categoria infantil. <p>";
else if ($numero >= 12 && $numero < 18)
    echo "<p> O nadador pertence a categoria juvenil. <p>";
else
    echo "<p> O nadador pertence a categoria adulto. <p>";
?>