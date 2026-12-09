<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulario</title>
</head>
<body>
    <header>
        <h1>meu primeiro formulario</h1>
    </header>
    <main>
        <section>
            <form action="./processaexem.php" method="POST">
                <label for="nome">nome: </label>
                <input type="text" name="nome" id="nome"><br>
                <label for="senha">senha: </label>
                <input type="password" name="senha" id="senha">
                <input type="reset" value="limpar">
                <input type="submit" value="enviar">
            </form>
            <hr>
           
        </section>
    </main>
</body>
</html>
