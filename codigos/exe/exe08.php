<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soma de Números Ímpares</title>
</head>
<body>
    <h1>Exercício 08</h1>
    <form action="" method="post">
        <label for="valor">Digite um número</label>
        <input type="text" name="valor" id="valor">

        <input type="submit" name="enviar" value="Enviar">
    </form>

    <?php 
    if(isset($_REQUEST['enviar'])){
        $n = intval($_REQUEST['valor']);
        $i = 0;
        $soma = 0;
        while($i <= $n){
            if($i%2 != 0){
                $soma += $i;
            }
            $i++;
        }
        echo $soma;
    }

    ?>
</body>
</html>