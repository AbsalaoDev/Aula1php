<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $usuario = "Admin";
    $senha = "1234";

    if ($usuario == "Admin" && $senha == "1234") {
        echo "Bem-vindo, Admin!";
    } elseif ($usuario == "Admin") {
        echo "Senha incorreta";
    } else {
        echo "Acesso negado";
    }
    ?>
</body>

</html>