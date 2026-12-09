<?php 
//Função simples sem argumento
function exibeMsg(){
    echo "Sou uma função";
}
exibeMsg();
echo "<hr>";

//Função simples com argumento
function exibeMsgArg($msg){
    echo $msg;
}

exibeMsgArg("Sou o argumento");
echo "<hr>";

//Função com cálculo aritmético
function soma($a, $b){
    return $a + $b;
}

echo soma(2,2);
echo "<hr>";
//Ou
$result = soma(3,2);
echo $result;
echo "<hr>";

function verificaIdade($i){
    if($i>= 18){
        echo "Maior de idade :) <br>";
    } else {
        echo "Menor de idade :( <br>";
    }
}
verificaIdade(17);
verificaIdade(20);
echo "<hr>";

function pares($a){
    for ($i=1;$i<=$a;$i++){
        if($i%2==0){
            echo "O número $i:<br>É par.<br>";
        }
    }
}
pares(10);
echo "<hr>";

function impares($a){
    for ($i=1;$i<=$a;$i++){
        if($i%2==1){
            echo "O número $i:<br>É ímpar.<br>";
        }
    }
}
impares(10);
echo "<hr>";
?>