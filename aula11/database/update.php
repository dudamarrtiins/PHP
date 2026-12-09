<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Atualiza Aluno</h1>
    <form action="" method="post">
        <label for="aluno">Aluno: </label>
        <input type="text" name="nome" id="Nome: ">
        <input type="submit" value="Apagar">
    </form>

    <?php 
require_once 'conect.php';

$n_nome = 'Nicoli';
$id = 4;

try {
$sql = "UPDATE alunos SET nome = :nome WHERE id = :id";


$stmt = $conexao->prepare($sql);
$stmt ->bindParam(":nome",$n_nome);
$stmt->bindParam(":id",$id);
$stmt->execute();

echo "<br>Registro Atualizado";
} catch (PDOException $e){
    echo "Erro: ".$e->getMessage();
}

?>
</body>
</html>