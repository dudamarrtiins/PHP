<?php 

//  defindo as variaveis 

$faturamentoDia = 4000; // variavel de faturamento por dia
$faturamentoMes = $faturamentoDia * 31; // multiplica o faturamento do dia pelo mes
$quantidadeProjetos = 80; // quantidade de projetos
$anoAtual = 2026; // ano atual
$anoFundacao = 2025; // ano de fundação
$idadeEmpresa = $anoAtual - $anoFundacao; // descobrindo a idade da empresa
$numFuncionarios = 15;

echo "🏗️ Delux: Moveis planejados!🏗️<br> "; // colocando o nome da empresa

echo " <br> A delux é uma renomada empresa de Moveis Planejados, tendo $idadeEmpresa ano de mercado.";

echo "contamos com" .$numFuncionarios." funcionarios em nosso grupo de colaboradores, <br>"; 
// contatenando 

echo "faturamos cerca de $faturamentoDia por dia, que resulta em $faturamentoMes ao mes.Realizamos mais projetos do que uma empresa de $idadeEmpresa ano, sendo $quantidadeProjetos > 20 <br>";
// descrição das atividades da empresa

?>