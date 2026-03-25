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
    
    $a = 10;
    $b = 20;
    $c = 30;

    # operadores "e"
    $op_e = $a >= $b and $b >= $c;
    $op_ee = $a <= $b && $b <= $c;

    # operadores "ou"
    $op_or = $a >= $b or $c >= $b;
    $op_ort = $b >= $a || $b >= $c;

    # operador xor

    $op_xor = ($c >= $b xor $a >= $b);
    $op_xort = ($a >= $b xor $c >= $b);

    var_dump($op_e, $op_ee, $op_or, $op_ort, $op_xor, $op_xort);

    ?>
        
</body>
</html>