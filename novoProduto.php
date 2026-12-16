<?php
require_once "verificacaoLogin.php";
require_once "conexao.php";

$mensagem = "";

$resultadoCategorias = $conexao->query("SELECT idCategoria, nomeCategoria FROM Categoria");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nomeProduto = trim($_POST["nomeProduto"] ?? "");
    $descricaoProduto = trim($_POST["descricaoProduto"] ?? "");
    $precoProduto = $_POST["precoProduto"] ?? "";
    $idCategoria = $_POST["idCategoria"] ?? "";

    if ($nomeProduto !== "" && $precoProduto !== "" && $idCategoria !== "") {
        $precoDecimal = (float) $precoProduto;
        $categoriaInt = (int) $idCategoria;

        try {
            $stmt = $conexao->prepare(
                "INSERT INTO Produto (nomeProduto, descricaoProduto, precoProduto, idCategoria) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssdi", $nomeProduto, $descricaoProduto, $precoDecimal, $categoriaInt);
            $stmt->execute();
            $stmt->close();

            $mensagem = "Produto cadastrado com sucesso.";
        } catch (mysqli_sql_exception $erro) {
            $mensagem = "Erro ao cadastrar o produto.";
        }
    } else {
        $mensagem = "Preencha todos os campos para cadastrar o produto.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Novo Produto</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Aboreto&family=Arapey:ital@0;1&family=Work+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css">
    </head>

    <body>
        <?php require_once "menu.php"; ?>

        <main class="container my-4">
            <h1>Novo Produto</h1>

            <?php if ($mensagem !== ""): ?>
                <p><?php echo htmlspecialchars($mensagem); ?></p>
            <?php endif; ?>

            <form action="novoProduto.php" method="POST">
                <div class="mb-3">
                    <label class="form-label" for="nomeProduto">Nome:</label>
                    <input class="form-control" type="text" id="nomeProduto" name="nomeProduto" maxlength="40" required class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="descricaoProduto">Descrição:</label>
                    <textarea class="form-control" id="descricaoProduto" name="descricaoProduto" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="precoProduto">Preço:</label>
                    <input class="form-control" type="number" id="precoProduto" name="precoProduto" step="0.01" min="0" required class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="idCategoria">Categoria:</label>
                    <select class="form-control" id="idCategoria" name="idCategoria" required>
                        <option value="">Selecione uma categoria</option>
                        <?php if ($resultadoCategorias && $resultadoCategorias->num_rows > 0): ?>
                            <?php while ($categoria = $resultadoCategorias->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($categoria["idCategoria"]); ?>">
                                    <?php echo htmlspecialchars($categoria["nomeCategoria"]); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <button type="submit">Salvar produto</button>
            </form>
        </main>

        <?php require_once "rodape.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>                     
    </body>
</html>