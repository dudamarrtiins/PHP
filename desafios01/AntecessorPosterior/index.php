<!DOCTYPE html>
<html lang="en">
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
    <title>antecessor e sucessor</title>
</head>
<body>
    <header>
        <h1></h1>
    </header>
    <main>
        <div>
            <form action="" method="post">
                <label for="num">Insira um numero: </label><br>

                <input type="number" name="num" id="num">
                <input type="submit" value="enviar">
            </form>
        </div>
            <div>
                <?php 
                if ($_SERVER['REQUEST_METHOD'] == "POST") {
                $num = $_POST['num'];
                //Mostrar numero
                echo "<hr>";
                echo "Numero: $num<br>";
                //Mostrar numero -1
                echo "Ancetecessor: " . $num - 1 . "<br>";
                //Mostrar numero +1
                echo "Sucessor: " . $num + 1 . "<br>";
            }
                ?>
            </div>
    </main>
</body>
</html>
// o que faz
// receber o numero do usuario
// mostrar o numero 
// mostrar antecessor = numero -1 
// mostrar o sucessor = numero +1
