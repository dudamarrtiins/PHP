<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Bienal</title> //adiciona o titulo
</head>
<body>
    <header> // cria o cabeçalho
    <strong>Se cadastre na Bienal!</strong>// titulo em negrito
    <h4>Coloque seus dados abaixo, para realizar sua inscrição:</h4>
    </header>

    <main>
        <section>// seção
            <form action="./processa.php" method="post">
            // coloca o metodo e fala para onde deve ir as informações
            <label for="nome">nome: </label>
            <input type="text" name="nome" id="nome"<br>
            // cria uma caixinha (campo) para o nome
            <label for="email">email: </label>
            <input type="email" email="email" id="email">
            // cria uma caixinha (campo) para o email
            <label for="number">idade: </label>
            <input type="number" number="number" id="idade">
            // cria uma caixinha (campo) para a idade
            <input type="reset" value="limpar">
            // botão para para limpar
            <input type="submit" value="enviar">
            // botão para enviar
        </section>
    </main>

</body>
</html>