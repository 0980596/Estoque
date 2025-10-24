<?php
include "../app/config/conexao.php";

$ok = null;
$erro = null;
$p = null;

$id = $_GET['id'] ?? null; // caso nao tenha id na url, atribui null

if ($id !== null) {
    $s = $conn->prepare("SELECT nome, preco, quantidade, descricao FROM PRODUTOS WHERE id = ?");
    $s->bind_param("i", $id);
    $s->execute();
    $result = $s->get_result();
    $p = $result->fetch_assoc() ?: null;
    $s->close();
}

if ($p && ($_SERVER['REQUEST_METHOD']) === "POST") {
    if (isset($_POST["salvar"])) {
        $nome = trim($_POST['nome'] ?? '');
        $preco = trim($_POST['preco'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $quantidade = trim($_POST['quantidade'] ?? '');
        if ($nome === '' || $preco === '' || $descricao === '' || $quantidade === '') {
            $erro = "Preencha os campos necessarios";
        } else {
            $preco = (float) $preco;
            $quantidade = (int) $quantidade;
            $s = $conn->prepare("UPDATE PRODUTOS SET nome = ?, preco = ?, quantidade = ?, descricao = ? WHERE id = ?");
            $s->bind_param("sdisi", $nome, $preco, $quantidade, $descricao, $id);
            $ok = $s->execute() ? "Atualizado com sucesso!" : "Erro ao atualizar";
            $s->close();
            $p = ['nome' => $nome, 'descricao' => $descricao, 'preco' => $preco, 'quantidade' => $quantidade];
        }
    }
}

// CORREÇÃO: mover exclusão para fora do if ($p && ...)
if (isset($_POST["excluir"]) && !$erro && $id !== null) {
    $s = $conn->prepare("DELETE FROM PRODUTOS WHERE id = ?");
    $s->bind_param("i", $id);
    $s->execute();
    if ($s->affected_rows > 0) {
        $ok = "Produto excluído com sucesso!";
        $p = null;
    } else {
        $erro = "Erro ao excluir o produto.";
    }
    $s->close();
    header("Location: ./index.php");
    exit;
}
?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Editar/Excluir Produto</title>
    <link rel="stylesheet" href="../assets/css/editar.css">
</head>

<body>

    <h2>Editar / Excluir Produto</h2>

    <?php if (!empty($ok)): ?>
        <p><?= $ok ?></p>
    <?php endif; ?>

    <?php if (!empty($erro)): ?>
        <p><?= $erro ?></p>
    <?php endif; ?>

    <?php if ($p) : ?>
        <form method="post">
            <label>nome</label>
            <input name="nome" required value="<?= htmlspecialchars($_POST['nome'] ?? ($p['nome'] ?? '')) ?>">

            <label>preço</label>
            <input name="preco" type="number" step="0.01" inputmode="decimal" required value="<?= htmlspecialchars($_POST['preco'] ?? ($p['preco'] ?? '')) ?>">

            <label>quantidade</label>
            <input name="quantidade" type="number" min="0" required value="<?= htmlspecialchars($_POST['quantidade'] ?? ($p['quantidade'] ?? '')) ?>">

            <label>descrição</label>
            <input name="descricao" required value="<?= htmlspecialchars($_POST['descricao'] ?? ($p['descricao'] ?? '')) ?>">

            <button name="salvar" value="1">Salvar</button>
            <button name="excluir" value="1">Excluir</button>
            <a href="index.php">Cancelar</a>
        </form>
    <?php else: ?>
        <p>Produto não encontrado.</p>
        <p><a href="index.php">Voltar</a></p>
    <?php endif; ?>

</body>
</html>
