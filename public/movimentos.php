<?php
include "../app/config/conexao.php";
$sql = "
select
m.id,
p.nome as produto,
m.tipo,
m.quantidade,
m.usuario_nome,
m.criado_em
from movimentos as m
INNER JOIN
PRODUTOS as p 
on p.id =m.produto_id;";

$result = $conn->query($sql);
$movimentos = $result ? $result->fetch_all(mode: MYSQLI_ASSOC) : [];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Movimentos</title>
<?php if(count( $movimentos) === 0) : ?>
    <p>Nenhum movimento encontrado</p>
    <?php else: ?>

</head>

<body>
    <nav>
        <a href="/cadastrar.php">cadastrar produtos</a> |
        <a href="/movimentar.php">movimentar</a> |
        <a href="/index.php">produtos</a>
    </nav>

    <h1>Movimentos</h1>

    <div>
        <?php foreach ($movimentos as $m) : ?>
        <div>
            <p><b>Produto:</b> <?= $m['produto']?> </p>
            <p><b>Tipo:</b> <?= $m['tipo']?> </p>
            <p><b>Quantidade:</b> <?= $m['quantidade']?> </p>
            <p><b>Usuário:</b> <?= $m['usuario_nome']?> </p>
            <p><b>Data:</b> <?= $m['criado_em']?> </p>
            <hr />
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</body>

</html>