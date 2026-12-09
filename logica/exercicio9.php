<?php 
echo "Esse programa soma todos os números de uma lista\n";

$lista = [];

do{
    $usuario = readline("\ninsira um valor ou zero para sair\n");
    if($usuario != 0){
    array_push($lista, $usuario);
    }
}while($usuario != 0);

foreach($lista as $valor){ 
    echo "\n valor: ". $valor;
} //  para não ficar aparecendo o array

//print_r($lista); - dessa forma funciona tbmm, mas fica aparecendo o array

echo "A soma da lista: ". array_sum($lista)."\n";
?>