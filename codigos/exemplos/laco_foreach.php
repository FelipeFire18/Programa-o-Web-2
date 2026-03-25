<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>FOREACH</h1>

    <?php
    $frutas = [
                ['id'=>1, 'fruta'=> "uva"],
                ['id'=>2, 'fruta'=> "maça"],
                ['id'=>3, 'fruta'=> "pera"]
              ];
    
    foreach($frutas as $k=>$fruta){
        echo $fruta['id']. ' - '.$fruta['fruta'].'<br>';
    }
    ?>
</body>
</html>