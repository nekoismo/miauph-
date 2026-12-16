<?php
require_once "verificacaoLogin.php";
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cardapio.php");
    exit;
}

$idProduto = (int) ($_POST["idProduto"] ?? 0);

if ($idProduto > 0) {
    try {
        $stmt = $conexao->prepare("DELETE FROM Produto WHERE idProduto = ?");
        $stmt->bind_param("i", $idProduto);
        $stmt->execute();
        $stmt->close();

        $_SESSION["mensagemCardapio"] = "Produto excluído com sucesso.";
    } catch (mysqli_sql_exception $erro) {
        $_SESSION["mensagemCardapio"] = "Erro ao excluir produto.";
    }
} else {
    $_SESSION["mensagemCardapio"] = "Erro ao excluir produto.";
}

header("Location: cardapio.php");
exit;
?>