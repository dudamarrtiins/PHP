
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
    <title>Calculadora de idade</title>
</head>
<body>
    <header>
        <h1>Calculadora de idade</h1>
    </header>
    <main>
        <div>
            <form action="" method="post">
                <label for="num1">Ano de nascimento: </label><br>
                <input type="number" name="num1" id="num1">

                <!-- para saber o ano atual-->
                <label for="num2">Quer Saber sua idade em qual ano?: </label><br>
                <input type="number" name="num2" id="num2">
                <input type="submit" value="enviar"> <!-- para enviar-->
            </form>
        </div>
            <div>
                <?php 
                if($_SERVER['REQUEST_METHOD'] == "POST") {
                $num = $_POST['num1']; // num1 = nasc

                // variavel com o ano que quer saber
                $num2 = $_POST['num2'];
                // calcula a diferença:
                $idade = $num2 - $num;
                echo "Em ". $num. " Você terá ". $idade. "anos"; // mostra o resultado
                } 
                // se o metodo for o POST tudo que esta dentro desse if vai acontecer
                
                ?>
            </div>
    </main>
</body>
</html>

