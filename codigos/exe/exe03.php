<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array de Frutas</title>
</head>
<body>
    <h1>Exercício 03</h1>

    <?php 
    $frutas = [
        ['fruta' => 'Uva'],
        ['fruta' => 'Banana'],
        ['fruta' => 'Morango'],
        ['fruta' => 'Abacate'],
        ['fruta' => 'Jabuticaba'],
        ['fruta' => 'Maçã']
    ];
    foreach($frutas as $k => $fruta){
        echo $fruta['fruta'].'<br>';
    }

    ?>

</body>
</html>