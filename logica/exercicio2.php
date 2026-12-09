<?php 
echo "Esse programa faz uma comparação entre dois numeros\n ";

$numPri = (float)readline("Informe o primeiro número:");

$numSeg = (float)readline("\n Informe o segundo número:");

if($numPri == 0){
    echo "Não posso dividir por 0";
}

else{
    if($numPri == $numSeg){
    echo "Os dois números digitados são iguais!";
}

elseif($numPri > $numSeg){
    echo "O primeiro número é maior que o segundo";
}

else{
    echo "O segundo número é maior que o primeiro";
}
}


?>