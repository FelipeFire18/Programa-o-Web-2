<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "Olá Mundo!";
    
    echo "<br>";
    echo "<br>";

    $a = 10.0;
    $b = 20;
    $soma = $a + $b;

    echo $soma;

    echo "<br>";
    echo "<br>";

    $Nome = "V";
    $NOME = "E";
    $nome = "S";

    echo $Nome."-".$NOME."-".$nome;

    echo "<br>";
    echo "<br>";

    $false = FALSE;
    $true = TRUE;

    var_dump([$false, $true, $a, $b, $soma]);

    echo "<br>";
    echo "<br>";

    $array = array("id"=> 1, "cidade"=> "Ceres", "estado"=> "Goias");
    var_dump($array);

    Class Nome{

        public $nome;

        function usuario(){
            $this-> nome = "Felipe Ramos";
            return $this-> nome;
        }
    }
    echo "<br>";
    $obj = new Nome();
    echo $obj-> usuario(); //Saída: Felipe Ramos
    
    echo "<br>";
    echo "<br>";
    $nulo = NULL;
    var_dump($nulo);

    echo "<br>";
    echo "<br>";

    define('pi', 3.14,FALSE);

    echo pi;

    ?>
</body>
</html>