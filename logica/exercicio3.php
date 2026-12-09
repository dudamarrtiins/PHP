<?php 
echo "Esse programa verifica se o primeiro número digitado é divisivel pelo segundo \n";

$numPri = readline("Informe o primeiro número:");
$numSeg = readline("Informe o segundo número:");

if($numPri % $numSeg == 0){
    echo "O primeiro número é divisivel pelo segundo";
}

else
    echo "O primeiro número não é divisivel pelo segundo";
?>