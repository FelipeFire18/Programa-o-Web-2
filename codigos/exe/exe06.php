<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Números Pares</title>
</head>
<body>
    <h1>Exercício 06</h1>

    <?php 
    $n = 0;
    for($i = 0; $i <= 100; $i++){
        if($n%2 == 0){
            echo $n.'<br>';
        }
    $n++;
    }

    ?>
</body>
</html>