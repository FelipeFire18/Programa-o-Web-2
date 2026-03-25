<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Operadores de Concatenação</h1>

    <?php 
    $vetor = [];
    $nome = "Felipe";
    $sobrenome = "Ramos Silva Reis";
    $outroNome = ["Fernando"];

    echo $nomeCompleto = $nome. " " .$sobrenome;

    echo "<br>";

    echo $nome .= ' ' .$sobrenome;
    $vetor += [$nome];
    $vetor = array_merge($vetor, $outroNome);
    echo "<br>";
    print_r($vetor);
    ?>

</body>
</html>