
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <style>
        body{
            background-color: darkblue;
        }
        header h1 {
            text-align: center;
            color: lightgray;
        }

        main {
            background-color: lightgray;
            text-align: center;
            width: 30%;
            margin: auto;
            border: 2px solid black;
            border-radius: 10px;
            padding-top: 10px;
            padding-bottom: 10px;
        }
    </style>
    <title>Conversor de Moedas</title>
</head>
<body>
    <header>
        <h1>Conversor de Moedas</h1>
    </header>
    <main>
        <div>
            <form action="" method="post"> 
                <!-- pergunta a primeira nota-->
                <label for="real">Valor em reais: </label><br>
                <input type="number" name="real" id="real">
                
                <input type="submit" value="enviar"> <!-- para enviar-->
            </form>
        </div>
            <div>
                <?php 
                if($_SERVER['REQUEST_METHOD'] == "POST") {
                $real = $_POST['real']; // nota 1 armazena 

                $div = $real / 5.13;
               echo "O valor em Dolares é aproximadamente: " . number_format($div, 2);
               // o number_format é para mostrar uma quantidade x de casa
               // (aquii dentro coloca a $ e o n de casas)

            }  // se o metodo for o POST tudo que esta dentro desse if vai acontecer
                
                ?>
            </div>
    </main>
</body>
</html>

