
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
                <input type="submit" value="Sortear"> <!-- para enviar-->
            </form>
        </div>
            <div>
                <?php 
                $num = rand(17, 32);
                echo "O número sorteado foi $num";
                
                ?>
            </div>
    </main>
</body>
</html>

