<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💌</title>
</head>
<body>
    <h2> Club Cartas para Julieta💌</h2> <!--aqui é o titulo principal da pagina-->
    <h3>Seja bem vindo (a)! </h3> <!--aqui é o subtitulo da pagina -->
    <h4>Aqui Compartilhamos momentos, sonhos e sentimentos </h4>
    we
   
    <?php 
        // aqui estão as variaveis
        $nomeClub = "Club Cartas para Julieta"; 
        $nomeFundadora = "Maria Eduarda";
        $idadeFundadora = "16 anos";
        $anoFundacao = "2025";
        $quantidadeVoluntarios = "04";
        $quantidadeCartas = "100";
        
        // aqui esta a foto do filme 
        echo '<img src="https://cloudfront-us-east-1.images.arcpublishing.com/estadao/RZUDKLQBZVIKZNKBJ7FHNB4YZI.jpg" alt="Filme "Cartas para Julieta" width="50%">';

        // aqui esta printando as variaveis e os textos
        echo "<br> O club $nomeClub, foi fundada em $anoFundacao, por $nomeFundadora aos seus $idadeFundadora. Atualmente temos $quantidadeVoluntarios voluntarios, <br> somos um club de troca de cartas, inspirado no filme: Cartas para Julieta de 2010. <br> Para participar mande mensagem no número abaixo, esperamos por sua carta! 💌 ";

        echo "<br> <strong>Entre em contato por:</strong> (14)89023-4576 💌";

    ?>

</body>
</html>