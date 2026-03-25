<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Operadores Lógicos</h1>

    <?php

    $a = true;
    $b = 20;
    $c = 30;

    # operadores "e"
    $op_e = $a >= $b and $b >= $c;
    $op_ee = $a <= $b && $b <= $c;

    # operadores "ou"
    $op_or = ($c >= $b) or ($a >= $b);
    $op_or_ = $b >= $a || $b >= $c;

    #operador xor

    $op_xor1 = (($c >= $b) xor ($a >= $b));
    $op_xor2 = (($a >= $b) xor ($c >= $b));

    #operador de negação

    $op_neg = !$a;



    var_dump([$op_e, $op_ee, $op_or, $op_or_,$op_xor1, $op_xor2, $op_neg ])



    ?>
</body>
</html>