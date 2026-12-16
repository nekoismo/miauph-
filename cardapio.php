<?php
require_once "verificacaoLogin.php";
require_once "conexao.php";

$mensagemCardapio = "";
    if (isset($_SESSION["mensagemCardapio"])) {
        $mensagemCardapio = $_SESSION["mensagemCardapio"];
        unset($_SESSION["mensagemCardapio"]);
    }

    $sql = "SELECT Produto.idProduto, Produto.nomeProduto, Produto.descricaoProduto, Produto.precoProduto, Categoria.nomeCategoria
            FROM Produto 
            INNER JOIN Categoria ON Produto.idCategoria = Categoria.idCategoria
            ORDER BY Categoria.nomeCategoria, Produto.nomeProduto";

    $resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cardápio</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Aboreto&family=Arapey:ital@0;1&family=Work+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css">
    </head>

    <body>
        <?php require_once "menu.php"; ?>

        <main class="container my-4">

            <h1>Cardápio</h1>

            <?php if ($mensagemCardapio !== ""): ?>
                <p><?php echo htmlspecialchars($mensagemCardapio); ?></p>
            <?php endif; ?>

            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Preço</th>
                            <th>Categoria</th>
                            <th>Editar</th>
                            <th>Excluir</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($produto = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($produto["idProduto"]); ?></td>
                                <td><?php echo htmlspecialchars($produto["nomeProduto"]); ?></td>
                                <td><?php echo htmlspecialchars($produto["descricaoProduto"]); ?></td>
                                <td><?php echo htmlspecialchars($produto["precoProduto"]); ?></td>
                                <td><?php echo htmlspecialchars($produto["nomeCategoria"]); ?></td>
                                <td><a class="btn btn-warning btn-sm" href="editarProduto.php?id=<?php echo htmlspecialchars($produto["idProduto"]); ?>">Editar</a></td>
                                <td>
                                    <form action="excluirProduto.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                        <input type="hidden" name="idProduto" value="<?php echo htmlspecialchars($produto["idProduto"]); ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php else: ?>
                <p>Nenhum produto cadastrado.</p>
            <?php endif; ?>

            <?php require_once "rodape.php"; ?>
        </main>
    
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>