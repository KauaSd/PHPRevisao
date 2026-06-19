O Maior de Três: Crie um programa que faça a leitura de 3 números digitados pelo
usuário através de um formulário e ao clicar no botão e programa deve informar qual é o
maior número dos 3. 
<?php
$num1 = (int)$_POST['num1'];
$num2 = (int)$_POST['num2'];
$num3 = (int)$_POST['num3'];

if ($num1 > $num2 $$ $num1 > $num3)
    echo "<p> $num1 é o maior número. <p>";
else if ($num2 > $num1 && $num2 > $num3)
    echo "<p> $num2 é o maior número. <p>";
else
    echo "<p> $num3 é o maior número. <p>";
?>