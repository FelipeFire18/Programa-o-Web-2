<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    echo "<h1>Operadores aritméticos</h1>";
    $a = 10;
    $b = 5;
    $soma = $a +$b;
    $sub = $a - $b;
    $mult = $a * $b;
    $div = $a / $b;
    $res = $a % $b;

    echo "Soma: {$a} + {$b} = {$soma} <br>";
    echo "Subtração: {$a} - {$b} = {$sub} <br>";
    echo "Multiplicação: {$a} X {$b} = {$mult} <br>";
    echo "Divisão: {$a} / {$b} = {$div} <br>";
    echo "Resto da Divisão: {$a} % {$b} = {$res} <br>";

    echo "<h1>Operadores de Comparação</h1>";
    
    ?>
</body>
</html>