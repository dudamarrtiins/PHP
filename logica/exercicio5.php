<?php 
echo "Esse programa informa se você foi aprovado \n";

$nota = readline("Informe a sua nota, por favor:");

if($nota >= 0 && $nota <=10){
    if($nota >= 7){
    echo "Você foi aprovado";
}

    else {
        echo "Você não foi aprovado";
}
}

else{
    echo "nota inválida";
}

?>