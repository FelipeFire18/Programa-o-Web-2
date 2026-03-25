<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>while</h1>

    <?php 

    $i = 0;

    echo "while <br>";

    while($i < 10){
        echo $i."<br>";
        $i++;
    }

    echo "Do While <br>";

    $i = 0;

    do{
        echo $i."<br>";
        $i++;
    }while($i < 10);

    ?>
</body>
</html>