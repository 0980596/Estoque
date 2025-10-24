<?php
include "../app/config/conexao.php";

$erro = null;

$regProdutos = $conn->query("SELECT id, nome FROM PRODUTOS ORDER BY nome ASC");
$semProdutos = !$regProdutos || $regProdutos->num_rows === 0;

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$semProdutos) {
    $produtoid = (int)($_POST["produto_id"] ?? 0);
    $tipo = $_POST["tipo"] ?? '';
    $quantidade = (int)($_POST["quantidade"] ?? 0);
    $usuario = trim($_POST["usuario"] ?? '');

    $tipoOK = $tipo === "entrada" || $tipo === "saida";
    if (!$produtoid || !$tipoOK || $quantidade <= 0 || $usuario === '') {
        $erro = "Preencha os campos corretamente.";
    } else {
        $delta = $tipo === "saida" ? -$quantidade : $quantidade;
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("UPDATE PRODUTOS SET quantidade = quantidade + ? WHERE id = ? AND quantidade + ? >= 0");
            $stmt->bind_param("iii", $delta, $produtoid, $delta);
            $stmt->execute();
            if ($stmt->affected_rows !== 1) {
                $conn->rollback();
                $erro = "Não é possível fazer o movimento.";
            } else {
                $stmt = $conn->prepare("INSERT INTO MOVIMENTOS (produto_id, tipo, quantidade, usuario_nome) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isis", $produtoid, $tipo, $quantidade, $usuario);
                $stmt->execute();
                $conn->commit();
                header("Location: /movimentos.php");
                exit;
            }
        } catch (Throwable) {
            $conn->rollback();
            $erro = "Erro ao salvar o movimento.";
        }
    }
}
?>

<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Movimentar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <a href="/cadastrar.php">cadastrar produtos</a> |
  <a href="/movimentar.php">movimentar</a> |
  <a href="/index.php">produtos</a>

  <h1>Movimentar</h1>

  <?php if ($semProdutos): ?>
    <p>Cadastre produtos antes de movimentar.</p>
  <?php else: ?>
    <?php if ($erro): ?>
      <p>Preencha os campos corretamente.</p>
    <?php endif; ?>

    <form method="post" action="/movimentar.php">
      <select name="produto_id" required>
        <option value="" selected disabled hidden>Produto…</option>
        <?php while ($p = $regProdutos->fetch_assoc()): ?>
          <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
        <?php endwhile; ?>
      </select>

      <select name="tipo" required>
        <option value="" selected disabled hidden>Tipo…</option>
        <option value="entrada">entrada</option>
        <option value="saida">saida</option>
      </select>

      <input type="number" name="quantidade" min="1" placeholder="quantidade" required>
      <input name="usuario" placeholder="usuário" required>
      <button>OK</button>
    </form>
  <?php endif; ?>

</body>
</html>
