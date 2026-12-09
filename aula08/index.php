<!DOCTYPE html>
<html lang="br-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bershka</title>
</head>
<body>
    <h4>Bershka</h4>
<?php 

function exibeBershka(){ // cria a função sem argumento
    echo "A útima moda em roupa de mulher e homem!"; // printa o que esta dentro da função
}
exibeBershka(); // chama a função

echo "<hr>"; // cria um linha
 echo "A Bershka é uma marca de roupas espanhola de fast-fashion voltada para o público jovem e a Geração Z. <br> Criada em 1998, ela pertence ao grupo Inditex — o mesmo dono da Zara,<br> Massimo Dutti e Pull&Bear —, funcionando com um estilo urbano,<br> moderno e focado nas redes sociais.<br>"; // printa um texto sobre a marca

function Soma($a, $b){ // cria uma função para utilizar na soma
    return $a + $b; // realiza o retorno 
}

echo "<hr>"; // cria uma linha

echo "<br> Connfira os  2010 modelos da nova coleção feminina e <br>0304 da nova coleção masculina! resultando em  " .Soma (2010,0304). "<br> novos modelos te esperando!"; // informa os valores de $a e $b para a soma ser realizada

echo "<hr>"; // cria uma linha

echo "Nossa marca trabalha com " .Soma (20,20). "  colaboradores para te atender da melhor forma!<br>"; // atribui os valores de $a e $b para uma nova soma seja realizada, assim reutilizando a função Soma
echo "Venha para a Bershka!" // printa uma frase

?>

</body>
</html>

