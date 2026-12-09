
subtração do salario menos o seu 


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
                <label for="salari">Digite o seu salario: </label><br>
                <input type="number" name="salari" id="salari">

                <input type="submit" value="enviar"> <!-- para enviar-->

                Considerando o salário mínimo de R$ 1.621,00
            </form>
        </div>
            <div>
                <?php 
                if($_SERVER['REQUEST_METHOD'] == "POST") {
                $salario = $_POST['salari']; // nota 1 armazenada

                echo "Quem recebe um salário de ". $salario;

                $calculo1 = $salario - 1.621;
                
                echo "Ganha ". $calculo1;

            }  // se o metodo for o POST tudo que esta dentro desse if vai acontecer
                
                ?>
            </div>
    </main>
</body>
</html>

