<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Trabalhando com Matriz Básica</h1>

    <?php 
    
    $linha = 10;
    $coluna = 10;

    for ($i = 0; $i < $linha; $i++){
        for ($j = 0; $j < $coluna; $j++){

            echo "{$i},{$j} &nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    ?>
<h1>Trabalhando com Matriz Identidade</h1>
    <?php
    for ($i = 0; $i < $linha; $i++){
        for ($j = 0; $j < $coluna; $j++){
            if($i == $j){
                echo "1 &nbsp;&nbsp;";
            } else {
                echo "0 &nbsp;&nbsp;";
            }
            //echo "{$i},{$j} &nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    ?>

    <h1>Trabalhando com Matriz na Diagonal Secundária</h1>
    <?php
    for ($i = 0; $i < $linha; $i++){
        for ($j = 0; $j < $coluna; $j++){
            if($i + $j == $linha - 1){
                echo "1 &nbsp;&nbsp;";
            } else {
                echo "0 &nbsp;&nbsp;";
            }
            //echo "{$i},{$j} &nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    ?>

    <h1>Trabalhando com Matriz Diagonal Superior</h1>
    <?php
    for ($i = 0; $i < $linha; $i++){
        for ($j = 0; $j < $coluna; $j++){
            if($i < $j){
                echo "1 &nbsp;&nbsp;";
            } else {
                echo "0 &nbsp;&nbsp;";
            }
            //echo "{$i},{$j} &nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    ?>

    <h1>Trabalhando com Matriz Diagonal Inferior</h1>
    <?php
    for ($i = 0; $i < $linha; $i++){
        for ($j = 0; $j < $coluna; $j++){
            if($i > $j){
                echo "1 &nbsp;&nbsp;";
            } else {
                echo "0 &nbsp;&nbsp;";
            }
            //echo "{$i},{$j} &nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    ?>

    <h1>Trabalhando com Matriz Aleatória</h1>

    <?php 
    $Matriz_l = [];
    $linha = 110;
    $coluna = 10;
    for ($i = 0; $i < $linha; $i++){
        $Matriz_c = [];
        $num = rand(0,99);
        for ($j = 0; $j > $coluna; $j++){
            array_push($Matriz_c, $num);
            var_dump($Matriz_c);
        }
        array_push($Matriz_l, $num);
        var_dump($Matriz_l);
        echo "<br>";
    }
    ?>


</body>
</html>