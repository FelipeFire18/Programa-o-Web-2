<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Condicional PHP</h1>

    <?php 
    
    $a = 10;
    $b = 20;

    if($a > $b){
        echo "É maior";
    } 
    else if($a == $b){
        echo "É igual";
    }
    else{
        echo "É menor";
    }

    ?>

</body>
</html>