<?php
include '../app/config/conexao.php';
$ok = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $preco = trim($_POST['preco'] ?? '');
    $quantidade = trim($_POST['quantidade'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    var_dump($_POST['descricao']);

    if ($nome === '' || $preco === '' || $quantidade === '' || $descricao === '') {
        $erro = "Preencha todos os campos";
    } else {
        $preco = str_replace(',', '.', $preco);
        $preco = (float) $preco;
        $quantidade = (int) $quantidade;

        $quey = "INSERT INTO PRODUTOS(nome, preco, quantidade, descricao) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($quey);
        $stmt->bind_param("ssds", $nome, $preco, $quantidade, $descricao);  // Alterado para 's' em todos

        if ($stmt->execute()) {
            $ok = "Produto cadastrado com sucesso!";
            header("Location: ./index.php");
            exit;
        } else {
            $erro = "Erro em salvar " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bartle&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/cadastrar.css">

</head>

<body>
    <h2>Cadastrar Produto</h2>
    <?php if ($ok) : ?>
        <p><?= $ok ?></p>
    <?php elseif ($erro) : ?>
        <p><?= $erro ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?= $_POST['nome'] ?? '' ?>" required>

        <label for="preco">Preço:</label>
        <input type="number" step="0.01" id="preco" name="preco" value="<?= $_POST['preco'] ?? '' ?>" required>

        <label for="quantidade">Quantidade:</label>
        <input type="number" id="quantidade" name="quantidade" value="<?= $_POST['quantidade'] ?? '' ?>" required>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao" required><?= $_POST['descricao'] ?? '' ?></textarea>

        <button type="submit">Cadastrar</button>
    </form>

    <a href="index.php">cancelar</a>

</body>

</html>