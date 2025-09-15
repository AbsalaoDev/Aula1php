<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $notas = [
    "pedro" => 10,
    "maria" => 5, 
    "joão" => 8,
    ];
    foreach($notas as $nome => $nota){
        echo "$nome tirou nota $nota <br>";
    }
    ?>
</body>
</html>