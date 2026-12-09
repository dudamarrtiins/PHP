<?php
require_once 'conect.php';

$id = 4;

$sql = "SELECT nome, turma, nasc, ativo, email FROM alunos WHERE id = :id";

try {
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    $aluno = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Aluno: {$aluno['nome']} <br>";
    echo "Turma: {$aluno['turma']}<br>";
    echo "Nasc: {$aluno['nasc']}<br>";
    echo "Ativo: {$aluno['ativo']}<br>";
    echo "Email: {$aluno['email']}<br>";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
