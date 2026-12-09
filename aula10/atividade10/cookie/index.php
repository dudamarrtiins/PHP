<?php 
setcookie("user", "novo usuario", time() + 120) ;
// definindo a chave, valor e o tempo de duração

if(isset($_COOKIE["user"])) {
    echo "Seja bem vindo " . $_COOKIE["user"];
} // se tiver cadastrado
else {
    echo "Usuário não cadastrado!";
} // se não tiver cadastrado
?>