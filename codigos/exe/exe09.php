<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays Associativos com Foreach</title>
</head>
<body>
    <h1>Exercício 09</h1>

    <?php
    
    $produtos = [
        ['preço' => 10.00, 'produto' => 'chocolate'],
        ['preço' => 25.50, 'produto' => 'bolo'],
        ['preço' => 12.00, 'produto' => 'salgadinho'],
        ['preço' => 7.00, 'produto' => 'coca-lata'],
        ['preço' => 15.00, 'produto' => 'carne moida'],
        ['preço' => 5.00, 'produto' => 'água']
    ];

    foreach($produtos as $k => $produto){
        echo "Produto: ".$produto['produto']." Preço: R$".$produto['preço'].'<br>';
    }

    ?>
</body>
</html>