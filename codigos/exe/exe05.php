<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somatório</title>
</head>
<body>
    <h1>Exercício 05</h1>

    <?php
    $soma = 0;
    $n = 0; 
    for($i =0; $i <=100; $i++){
        $soma += $n;
        $n++;
    }
    echo $soma;

    ?>

</body>
</html>