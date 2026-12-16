<?php
session_start();
require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    $stmt = $conexao->prepare("SELECT idUsuario, nomeUsuario, senhaUsuario FROM Usuario WHERE emailUsuario = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();

    if ($usuario && password_verify($senha, $usuario["senhaUsuario"])) {
        session_regenerate_id(true);
        $_SESSION["idUsuario"] = $usuario["idUsuario"];
        $_SESSION["nomeUsuario"] = $usuario["nomeUsuario"];

        header("Location: cardapio.php");
        exit;
    } else {
        $mensagem = "Informações de login inválidas.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Aboreto&family=Arapey:ital@0;1&family=Work+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css">
    </head>

    <body>
        <main class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h1 class="h3 text-center mb-4">Login</h1>

                            <?php if ($mensagem): ?>
                                <div class="alert alert-danger">
                                    <?php echo htmlspecialchars($mensagem); ?>
                                </div>
                            <?php endif; ?>

                            <form method="post" action="">
                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>

                                <div class="mb-3">
                                    <label for="senha" class="form-label">Senha</label>
                                    <input type="password" class="form-control" id="senha" name="senha" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Entrar</button>
                            </form>

                            <p class="text-center mt-3 mb-0">
                                Ainda não tem conta? <a href="cadastroUsuario.php">Cadastre-se aqui.</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>
</html>