<?php 
echo "esse programa classifica se a temperatura está fria, agradável ou quente: \n";

$temp = readline("Informe a temperatura, por favor:");

if($temp > 16 ){
    echo "Atemperatura está agradável";
}
elseif($temp >= 26){
    echo "A temperatura está quente";
}

else{
    echo "A temperatura está fria";
}
?>