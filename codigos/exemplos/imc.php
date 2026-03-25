<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMC</title>
</head>
<body>
    <h1>Calculo do IMC</h1>

    <form action="" method="get">
        <label for="nome">Nome</label><br>
        <input type="text" name="nome" id="nome"> <br> 

        <label for="peso">Peso</label><br>
        <input type="text" name="peso" id="peso"> <br> 

        <label for="altura">Altura</label><br>
        <input type="text" name="altura" id="altura"> <br> 

        <input type="submit" name="enviar" value="Enviar">
    
    </form>

    <?php

    if(isset($_REQUEST['enviar'])){
        $nome = $_REQUEST['nome'];
        $peso = floatval($_REQUEST['peso']);
        $altura = floatval($_REQUEST['altura']);

        $imc = $peso / pow($altura,2);


        if($imc <= 18.5){
            echo "Magreza";
        }else if($imc > 18.5 and $imc <= 24.9){
            echo "Normal";
        }else if($imc > 25.0 and $imc <= 29.9){
            echo "Sobrepeso nível I";
        }else if($imc > 30.0 and $imc <= 39.9){
            echo "Obesidade nível II";
        }else{
            echo "Obesidade Grave nível III";
        }
    }

    ?>

    
    
</body>
</html>