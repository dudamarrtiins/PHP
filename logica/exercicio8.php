<?php 
echo "esse programa cria uma tabuada:\n";

$numero = readline("Informe um número,por favor:");

// pega um numero e multiplica por todos os outros (1-10)

echo "----------- Tabuada do $numero -----------\n";
for($i = 1; $i <= 10; $i ++){
    $tabuada = $numero * $i;
    echo "$numero X $i = $tabuada \n";
}

?>