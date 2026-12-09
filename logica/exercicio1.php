<?php 
echo "esse programa classifica sua idade:";

$idade = readline("Informe sua idade por favor:");

if($idade > 65){
    echo "Você tem $idade e é sênior";
}
elseif($idade > 21){
    echo "Você tem $idade e é adulto";
}

else{
    echo "Você tem $idade e é criança";
}
?>