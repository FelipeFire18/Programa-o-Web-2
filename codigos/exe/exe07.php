<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loop Infinito com Break</title>
</head>
<body>
    <h1>Exercício 07</h1>

    <?php 
    $n = 1;
    while($n > 0){
        echo $n.'<br>';
        $n++;
        if($n == 18){
            break;
        }
    };
    ?>

</body>
</html>