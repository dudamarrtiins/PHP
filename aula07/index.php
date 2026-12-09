
<?php 
$livros = ["Jogos de herança", "O herdeiro perdido", "A aposta final","Os Irmãos Hawthorne", "Jogos Ocultos", "O Grande Jogo", "Rivais Gloriosos"];
// aqui esta sendo listado os livros

    echo "Os livros principais da Trinologia Jogos de Herança são: $livros[0], $livros[1] e  $livros[2]!";
    // aqui esta printando array, os $livros[0], $livros[1] e  $livros[2] especifica quais tevem ser printados

    echo "<hr>"; // aqui é para fazer uma linha (organização)
    echo "A coleção conta com todos esses titulos:<br>";
    // aqui é para deixara mais organizado
    // os <br> é para pular linha

foreach($livros as $livro){
    echo " $livro <br>"; 
   
}
// aqui vai printar tudo que tem dentro do array

?>