<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador Simples</title>
</head>
<body>
    <h1>Exercicio 01</h1>

    <form action="" method="post">
        <label for="valor">Digite um valor "n"</label>
        <input type="text" name = "valor" id = "valor"><br>

        <input type="submit" name="enviar" value="Enviar">

    </form>

    <?php 
    if(isset($_REQUEST['enviar'])){
        $n = intval($_REQUEST['valor']);

        for($i = 1; $i <= $n; $i++){
            echo "<p>Valor : {$i}</p>";
        }
    }
    ?>
</body>
</html>