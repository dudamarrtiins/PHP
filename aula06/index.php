
<?php

// definindo variavel
$funcionario = 10; // variavel funcionario

echo "Bem vindo na pagina de empregos Delux!<br> no momento:<br>";

//  faz a contagem
for ($i = 1; $i <= $funcionario; $i++) {
    echo "temos $i funcionario <br>";
}

//  faz a verificação da quantidae para printar
if ($funcionario < 10) {
    echo "Não temos funcionarios suficientes,entre em contato<br>";
} else {
    echo "temos funcionarios suficientes,obrigado<br>";
}

?>