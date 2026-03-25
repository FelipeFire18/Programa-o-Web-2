<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Trabalhando com Switch</h1>

    <?php 

    $op = 1;

    switch($op){
        case $op == 1:
            echo "O valor é 1";
            break;
        case $op ==2:
            echo "O valor é 2";
            break;
        default:
            echo "Valor inválido";
            break;
    }

    ?>

</body>
</html>