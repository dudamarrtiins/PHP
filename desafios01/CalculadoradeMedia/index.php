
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
    <title>Calculadora de Medias </title>
</head>
<body>
    <header>
        <h1>Calculadora de Medias </h1>
    </header>
    <main>
        <div>
            <form action="" method="post"> 
                <!-- pergunta a primeira nota-->
                <label for="nota1">Nota 1: </label><br>
                <input type="number" name="nota1" id="nota1">

                <!--pergunta o primeiro peso-->
                <label for="peso1">peso 1: </label><br>
                <input type="number" name="peso1" id="peso1">

                <!-- pergunta a segunda nota-->
                <label for="nota2">Nota 2: </label><br>
                <input type="number" name="nota2" id="nota2">

                <!--pergunta o segundo peso-->
                <label for="peso2">peso 2: </label><br>
                <input type="number" name="peso2" id="peso2">
                <input type="submit" value="enviar"> <!-- para enviar-->
            </form>
        </div>
            <div>
                <?php 
                if($_SERVER['REQUEST_METHOD'] == "POST") {
                $nota1 = $_POST['nota1']; // nota 1 armazenada
                $peso1 = $_POST['peso1']; // peso 1 armazenado
                $nota2 = $_POST['nota2']; // nota 2 armazenada
                $peso2 = $_POST['peso2']; // peso 2 armazenado

                $calculo1 = ($nota1 * $peso1) + ($nota2 * $peso2);
                $div1 = $calculo1 / 2;
                echo "O resultado da Media Ponderada é ". $div1. " de nota";

                $calculo2 = $nota1 + $nota2;
                $div2 = $calculo2 / 2;

                echo "<br> O resultado da Media  é ". $div2. " de nota";

            }  // se o metodo for o POST tudo que esta dentro desse if vai acontecer
                
                ?>
            </div>
    </main>
</body>
</html>

