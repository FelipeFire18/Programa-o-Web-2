<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Checagem de nota</h1>

    <form action="" method="get">
        <label for="nome">Nome</label><br>
        <input type="text" name="nome" required><br>

        <label for="nota1">Digite a nota 01</label><br>
        <input type="text" name="nota1" ><br>

        <label for="nota1">Digite a nota 02</label><br>
        <input type="text" name="nota2" ><br>

        <input type="submit" name="enviar" value="Enviar">

        <?php
            if(isset($_REQUEST['enviar'])){

                $nome = $_REQUEST['nome'];
                $nota1 = floatval($_REQUEST['nota1']);
                $nota2 = floatval($_REQUEST['nota2']);

                //var_dump([$nome, $nota1, $nota2]);

                $media = ($nota1 + $nota2)/2;

                echo "<br>";
                if($media >= 7.0){
                    echo "O aluno: {$nome}, está aprovado com a média = {$media}";
                }else if($media < 7.0 and $media >= 4.0){
                    echo "O aluno: {$nome}, está de exame final com a média = {$media}";
                }else{
                    echo "O aluno: {$nome}, está repaprovado com a média = {$media}";
                }
                
            }

            

        ?>

    </form>
</body>
</html>