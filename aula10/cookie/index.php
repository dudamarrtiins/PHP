<?php 
setcookie("user","maria eduarda", time() + 60);
// setcookie(chave,valor e tempo)
if(isset($_COOKIE["user"])) {
    echo "Cookie setado com o nome " . $_COOKIE["user"];
} else {
    echo "Cookie ainda não está definido.";
} // se nao for definido ele printa
?>
<!-- essa primeira parte está definindo o cookie, o user e quanto tempo vai durar.-->