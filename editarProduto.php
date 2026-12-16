<?php
require_once "verificacaoLogin.php";
require_once "conexao.php";

$mensagem = "";
$produto = null;
$categorias = [];

$resultadoCategorias = $conexao->query("SELECT idCategoria, nomeCategoria FROM Categoria");
if ($resultadoCategorias && $resultadoCategorias->num_rows > 0) {
    while ($cat = $resultadoCategorias->fetch_assoc()) {
        $categorias[] = $cat;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idProduto = (int) ($_POST["idProduto"] ?? 0);
    $nomeProduto = trim($_POST["nomeProduto"] ?? "");
    $descricaoProduto = trim($_POST["descricaoProduto"] ?? "");
    $precoProduto = $_POST["precoProduto"] ?? "";
    $idCategoria = (int) ($_POST["idCategoria"] ?? 0);

    if ($idProduto > 0 && $nomeProduto !== "" && $precoProduto !== "" && $idCategoria > 0) {
        $precoDecimal = (float) $precoProduto;

        try {
            $stmt = $conexao->prepare(
                "UPDATE Produto SET nomeProduto = ?, descricaoProduto = ?, precoProduto = ?, idCategoria = ? WHERE idProduto = ?"
            );
            $stmt->bind_param("ssdii", $nomeProduto, $descricaoProduto, $precoDecimal, $idCategoria, $idProduto);
            $stmt->execute();
            $stmt->close();

            $mensagem = "Produto atualizado com sucesso.";
        } catch (mysqli_sql_exception $erro) {
            $mensagem = "Erro ao atualizar produto.";
        }
    } else {
        $mensagem = "Preencha todos os campos obrigatórios.";
    }

    if ($idProduto > 0) {
        $stmtBusca = $conexao->prepare(
            "SELECT idProduto, nomeProduto, descricaoProduto, precoProduto, idCategoria FROM Produto WHERE idProduto = ?"
        );
        $stmtBusca->bind_param("i", $idProduto);
        $stmtBusca->execute();
        $resultadoProduto = $stmtBusca->get_result();
        $produto = $resultadoProduto->fetch_assoc();
        $stmtBusca->close();
    }
} else {
    $idProduto = (int) ($_GET["id"] ?? 0);

    if ($idProduto > 0) {
        $stmtBusca = $conexao->prepare(
            "SELECT idProduto, nomeProduto, descricaoProduto, precoProduto, idCategoria FROM Produto WHERE idProduto = ?"
        );
        $stmtBusca->bind_param("i", $idProduto);
        $stmtBusca->execute();
        $resultadoProduto = $stmtBusca->get_result();
        $produto = $resultadoProduto->fetch_assoc();
        $stmtBusca->close();

        if (!$produto) {
            $mensagem = "Produto não encontrado.";
        }
    } else {
        $mensagem = "ID de produto inválido.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar Produto</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Aboreto&family=Arapey:ital@0;1&family=Work+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css">
    </head>

    <body>
        <?php require_once "menu.php"; ?>

        <main class="container my-4">
            <h1>Editar Produto</h1>

            <p>
                <a href="cardapio.php">Voltar ao cardápio</a> |
                <a href="logout.php">Sair</a>
            </p>

            <?php if ($mensagem !== ""): ?>
                <p><?php echo htmlspecialchars($mensagem); ?></p>
            <?php endif; ?>

            <?php if ($produto): ?>
                <form action="editarProduto.php" method="POST">
                    <input class="form-control" type="hidden" name="idProduto" value="<?php echo htmlspecialchars($produto["idProduto"]); ?>">

                    <div class="mb-3">
                        <label class="form-label" for="nomeProduto">Nome:</label>
                        <input class="form-control" type="text" id="nomeProduto" name="nomeProduto" maxlength="40"
                            value="<?php echo htmlspecialchars($produto["nomeProduto"]); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="descricaoProduto">Descrição:</label>
                        <textarea class="form-control" id="descricaoProduto" name="descricaoProduto"><?php echo htmlspecialchars($produto["descricaoProduto"]); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="precoProduto">Preço:</label>
                        <input class="form-control" type="number" id="precoProduto" name="precoProduto" step="0.01" min="0"
                            value="<?php echo htmlspecialchars($produto["precoProduto"]); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="idCategoria">Categoria:</label>
                        <select class="form-control" id="idCategoria" name="idCategoria" required>
                            <option value="">Selecione uma categoria</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo htmlspecialchars($categoria["idCategoria"]); ?>"
                                    <?php if ((int) $categoria["idCategoria"] === (int) $produto["idCategoria"]) echo "selected"; ?>
                                    >
                                    <?php echo htmlspecialchars($categoria["nomeCategoria"]); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit">Salvar alterações</button>
                </form>

            <?php endif; ?>
            <?php require_once "rodape.php"; ?>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>