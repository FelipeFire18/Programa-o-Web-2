<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form action="" method="get">
        <label for="teste">teste</label>
        <input type="text" name="teste">
        <input type="submit" name="enviar" value="enviar">
    </form>


    <?php
    if(isset($_REQUEST['enviar'])){
        echo "OK";
    }
    

    ?>
</body>
</html>