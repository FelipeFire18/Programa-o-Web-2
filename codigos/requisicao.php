<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Checagem de nota</h1>

    <form action= "" method = "post">
        <label for="nome">Nome</label><br>
        <input type="text" name="nome" required><br>

        <label for="nota1">Digite a nota 1</label><br>
        <input type="text" name="nota1"required><br>

        <label for="nota2">Digite a nota 2</label><br>
        <input type="text" name="nota2" required><br>

       <button type="submit">Verificar</button><br>



    </form>
    <?php 
    
        if(isset($_REQUEST['enviar'])){
            $nome = $_REQUEST['nome'];
            $nota1 = $_REQUEST['nota1'];
            $nota2 = $_REQUEST['nota2'];

            //var_dump([$nome, $nota1, $nota2]);

            $media = (floatval($nota1) + floatval($nota2))/2;

            echo'<br>';

            if($media >=7){
                echo "O aluno: {$nome}, está aprovado, com a média = {$media}";
            }
            else if($media <7 and $media >=4){
                echo "O aluno: {$nome}, está de exame final, com a média = {$media}";
            }
            else{
                echo "O aluno: {$nome}, está reprovado, com a média = {$media}";
            }
        }
    
    ?>
</body>
</html>