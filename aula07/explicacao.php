<?php 
$alunos = ["migo ti", "miga mi", "miga le", "miga du", "miga ni", "miga lu"];

// echo $alunos[2]

for($i=0; $i<count($alunos); $i++){
    echo "aluno: $alunos[$i]<br>";
}
echo "<hr>";
foreach($alunos as $a){
    echo "alunos $a <br>"; 
    // percore todos sos alunos e os chama de a
    // faz como se fosse um for
}

$profissoes = [
    ["nicoli", 16, "estudante"],
    ["luna", 16, "estudante"]
];

echo "<hr>";
foreach($profissoes as $p){
    echo "nome: $p[0] idade: $p[1], cargo: $p[2]<br>";
}

echo "<hr">
 $dic = [
    "nome" => "Maria Eduarda",
    "idade" => 16,
    "cargo" => "estudante"
 ];

 echo $dic["idade"];

?>