
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testador de Senha</title>
</head>
<body>

  <form action="" method="POST">
        <label for="senha">Senha: </label>
        <input type="password" name="senha">
        <input type="submit" value="Quebrar!">
    </form>
 <?php
    if (isset($_POST["senha"])) {
        $senha = $_POST["senha"];
        $atual = 0;
        while ($atual != $senha) {
            echo "Testando senha: $atual <br>";
            $atual++;
        }
        echo "Sua senha foi quebrada com sucesso: $atual";
    }
    ?>
</body>
</html>
