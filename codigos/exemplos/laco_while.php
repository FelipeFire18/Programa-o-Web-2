<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>While</h1>
    <?php
    echo "While <br>";
    $i = 10;
    while($i < 10){
        echo $i."<br>";
        $i++;
    }

    echo "do while <br>";
    $i = 10;
    do{
        echo $i."<br>";
        $i++;
    }while($i < 10);


    ?>
</body>
</html>