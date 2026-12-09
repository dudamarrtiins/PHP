<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienal</title>
</head>
<body>
    <?php
    session_start();
    echo "Seja bem vindo: " . $_SESSION["user"]. "<br>"; // printando mensagem de boas vindas 
    echo "Neste site estão todas as informações mais importantes do maior evento literario do mundo!"
    ?>
    <br> <!-- para pular linha -->
    <a href=.\index.php>Voltar a pag inicial</a> <!-- para voltar na pag inicial -->
</body>
</html>