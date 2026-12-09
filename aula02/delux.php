<?php 
    echo "Bem Vindo (a) a Delux: Moveis Planejados!<br>";

   // definindo variaveis
    $nomeEmpresa = "Delux"; 
    $nomeDona = "Maria Eduarda";
    $idadeDona = "16 anos";
    $anoFundacao = "2025";
    $quantidadeFuncionarios = "20";
    $faturamento = "10.000,90";
    $quantidadeProjetos = "10";
    $quantidadeMentoria = "04";
    $ativa = "true";

    echo "Sobre nós: <br>"; // printa
   

    // printa as variaveis 
    echo "A empresa $nomeEmpresa, foi fundada em $anoFundacao, por $nomeDona aos seus $idadeDona. Atualmente temos $quantidadeFuncionarios funcionarios, <br> e faturamos cerca de $faturamento ao mes.  Ao decorrer dessa caminhada já fizemos $quantidadeProjetos projetos <br> finalizados e realizamos $quantidadeMentoria mentorias ao redor do Brasil!";

    $ativa = true;
    echo $ativa ? "Nossa empresa está ativa": "Nossa empresa não está ativa";

?>