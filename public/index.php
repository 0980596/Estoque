<?php include "../app/config/conexao.php";

# conexao com banco de dados
$sql = "SELECT * FROM PRODUTOS";
$result = $conn->query($sql);
$produtos = $result ? $result ->fetch_all(mode: MYSQLI_ASSOC) : [];

?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="./assets/css/home.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <a href="/cadastrar.php"> Cadastrar Produtos </a>
    <a href="/movimentar.php"> Movimetar </a>
    

    <h1>Produtos</h1>

    <?php if(count($produtos) === 0) :?>
        <p>Não exite produto cadastrado.</p>

    <?php else: ?>

        <div class="produtos">
            <?php foreach($produtos as $p) :  ?>

                <div class="produto">

                    <img width="200" src="https://placehold.co/200" alt="">
                    <h2> <?= $p["nome"]?> </h2>
                    <p> <?= $p["descricao"]?> </p>
                    <p> <?= $p["quantidade"]?> </p>
                    <p> <?= $p["preco"]?> </p>

                    <a href="./editar.php?id= <?=$p["id"]?> ">Editar</a>
                </div>

                <?php endforeach ?>
        </div>

        <?php endif; ?>

</body>

</html>