<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
</head>
<body>
    <h1>Exercício 02</h1>

    <form action="" method="post">
        <label for="valor">Digite o número que deseja saber a tabuada</label>
        <input type="text" name="valor" id="valor"><br>

        <input type="submit" name="enviar" value="Enviar">

    </form>

    <?php 
    
    if(isset($_REQUEST['enviar'])){
        $n = intval($_REQUEST['valor']);
        $m=0;
        for($i = 0; $i <=10; $i++){
            $r = $n * $m;
            echo "<p>Resultado de {$n} x {$m}: {$r}</p>";
            $m++;
        }
    }

    ?>

</body>
</html>