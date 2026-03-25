<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


    <h1>Trabalhando com matriz básica</h1>

    <?php
    $linha = 10;
    $coluna = 10;

    for($i=0; $i < $linha; $i++){
        for($j=0; $j < $coluna; $j++){
            echo "{$i},{$j}&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    ?>

    <h1>Trabalhando com matriz identidade</h1>

    <?php
    $linha = 10;
    $coluna = 10;

    for($i=0; $i < $linha; $i++){
        for($j=0; $j < $coluna; $j++){
            if($i == $j){
                echo "1 &nbsp;&nbsp;";
            }
            else{
                echo "0 &nbsp;&nbsp;";
            }
        }
        echo "<br>";
    }
    ?>

    

    <h1>Trabalhando com matriz na diagonal secundaria</h1>

    <?php
    $linha = 10;
    $coluna = 10;

    for($i=0; $i < $linha; $i++){
        for($j=0; $j < $coluna; $j++){
            if($i + $j == $linha - 1){
                echo "1 &nbsp;&nbsp;";
            }
            else{
                echo "0 &nbsp;&nbsp;";
            }
        }
        echo "<br>";
    }

    ?>

    <h1>Trabalhando com matriz superior</h1>

    <?php
    $linha = 10;
    $coluna = 10;

    for($i=0; $i < $linha; $i++){
        for($j=0; $j < $coluna; $j++){
            if($i < $j){
                echo "1 &nbsp;&nbsp;";
            }
            else{
                echo "0 &nbsp;&nbsp;";
            }
        }
        echo "<br>";
    }

    ?>

        <h1>Trabalhando com matriz aleatoria</h1>

    <?php
    $linha = 10;
    $coluna = 10;
    $matriz_l = [];

    for($i=0; $i < $linha; $i++){
        $matriz_c = [];  
        for($j=0; $j < $coluna; $j++){
            $num = rand(10,99);
            array_push($matriz_c, $num);
        }
        array_push($matriz_l,$matriz_c);
    }

    for($i=0; $i < count($matriz_l); $i++){
        for($j=0; $j < count($matriz_l[0]); $j++){
            $v = $matriz_l[$i][$j];
            echo "{$v}&nbsp;&nbsp;";
        }
        echo "<br>";
    }

    ?>

        <h1>Trabalhando com matriz soma da maior linha</h1>

    <?php
    $linha = 10;
    $coluna = 10;
    $matriz_l = [];


    for($i=0; $i < $linha; $i++){
        $matriz_c = [];  
        for($j=0; $j < $coluna; $j++){
            $num = rand(10,99);
            array_push($matriz_c, $num);
        }
        array_push($matriz_l,$matriz_c);
    }

    $maior_soma = 0;
    $melhor_i = Null;

    for($i=0; $i < count($matriz_l); $i++){
        $soma = 0;
        for($j=0; $j < count($matriz_l[0]); $j++){
            $soma += $matriz_l[$i][$j];
            $v = $matriz_l[$i][$j];
            echo "{$v}&nbsp;&nbsp;";
        }
        if($soma > $maior_soma){
            $maior_soma = $soma;
            $melhor_i = $i;
        }
        echo "<br>";
    }

    echo " maior linha é {$melhor_i}, maior valor é {$maior_soma}";

    ?>

        <h1>Trabalhando com matriz maior linha</h1>

    <?php
    $linha = 10;
    $coluna = 10;
    $matriz_l = [];

    for($i=0; $i < $linha; $i++){
        $matriz_c = [];  
        for($j=0; $j < $coluna; $j++){
            $num = rand(10,99);
            array_push($matriz_c, $num);
        }
        array_push($matriz_l,$matriz_c);
    }

    $maior_valor = 0;
    $melhor_i = Null;

    for($i=0; $i < count($matriz_l); $i++){
        $soma = 0;
        for($j=0; $j < count($matriz_l[0]); $j++){
            $v = $matriz_l[$i][$j];
            $soma += $matriz_l[$i][$j];
            echo "{$v}&nbsp;&nbsp;";
        }
        if($soma > $maior_valor){
            $maior_valor = $soma;
            $melhor_i = $i;
        }
        echo "<br>";
    }
    echo "A maior linha é {$melhor_i}, Maior valor é {$maior_valor}";

    ?>
    
</body>
</html>