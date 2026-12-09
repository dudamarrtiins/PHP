<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
   require_once 'header.php';
    ?>
    <!-- se não carregar ele, nao funciona mais nada-->
    <section>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste dignissimos qui nihil voluptatem illum doloribus ipsa et voluptatibus officia iure facere accusamus error at recusandae praesentium maxime, corporis architecto libero?
    </section>
    <a href="pag2.php">Acesse a pagina 2</a>
    <?php 
    include 'footer.php';
    ?>
    <!-- o include, se nao carregar ele só ignora-->
</body>
</html>