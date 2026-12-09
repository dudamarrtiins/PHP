<?php
//  defindo as variaveis 

$faturamentoDia = 4000; // variavel de faturamento por dia
$faturamentoMes = $faturamentoDia * 31; // multiplica o faturamento do dia pelo mes
$quantidadeProjetos = 80; // quantidade de projetos
$anoAtual = 2026; // ano atual
$anoFundacao = 2025; // ano de fundação
$idadeEmpresa = $anoAtual - $anoFundacao; // descobrindo a idade da empresa
$numFuncionarios = 15; // definindo o numero de funcionarios
$tipoEmpresa = "construção"; // definido o tipo de empresa

// printando o texto geral:
echo "🏗️ Delux: Moveis planejados!🏗️<br> "; // colocando o nome da empresa

echo " <br> A delux é uma renomada empresa de Moveis Planejados, tendo $idadeEmpresa ano de mercado.";

echo "contamos com" . $numFuncionarios . " funcionarios em nosso grupo de colaboradores, <br>";
// contatenando 

echo "faturamos cerca de $faturamentoDia por dia, que resulta em $faturamentoMes ao mes.Realizamos mais projetos do que uma empresa de $idadeEmpresa ano, sendo $quantidadeProjetos > 20 <br>";

// descrição das atividades da empresa
switch ($tipoEmpresa) {
    case "construção": // se a case for "construção"
        echo "Nossa empresa atua no ramo de Construção<br>"; // printa o texto
        break; // finaliza 

    case "imobiliaria": //se a case for "imobiliaria"
        echo "Essa empresa atua como imobiliaria";
        break; // finaliza

    default: // se nenhuma opção são validas
        echo "Descrição não identificada";
        break; //
}

//aqui define o nivel da empresa:
if ($idadeEmpresa >=1) { //compra com >= 1
    echo "Esta empresa esta como iniciante";// define como inicinate
} elseif ($idadeEmpresa == 10) { // compra com 10
    echo "Esta empresa é intermediario"; // define como intermediario
} else { // se nenhuma das opçoes são validas
    echo "Esta empresa é avançada"; // define como avançada
}
?>