<?php
require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome  = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($nome !== "" && $email !== "" && $senha !== "") {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $stmt = $conexao->prepare(
                "INSERT INTO Usuario (nomeUsuario, emailUsuario, senhaUsuario) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $nome, $email, $senhaHash);
            $stmt->execute();
            $stmt->close();

            $mensagem = "Cadastro realizado com sucesso.";
        } catch (mysqli_sql_exception $erro) {
            if ($erro->getCode() === 1062) {
                $mensagem = "Este e-mail já está cadastrado.";
            } else {
                $mensagem = "Erro ao realizar o cadastro. Tente novamente.";
            }
        }
    } else {
        $mensagem = "Preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cadastro de Usuário</title>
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
                            <h1 class="h3 text-center mb-4">Cadastro de Usuário</h1>

                            <?php if ($mensagem !== ""): ?>
                                <div class="alert alert-<?php echo $mensagem; ?>">
                                    <?php echo htmlspecialchars($mensagem); ?>
                                </div>
                            <?php endif; ?>

                            <form action="cadastroUsuario.php" method="POST">
                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome</label>
                                    <input type="text" class="form-control" id="nome" name="nome" maxlength="60" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control" id="email" name="email" maxlength="120" required>
                                </div>

                                <div class="mb-3">
                                    <label for="senha" class="form-label">Senha</label>
                                    <input type="password" class="form-control" id="senha" name="senha" minlength="6" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
                            </form>

                            <p class="text-center mt-3 mb-0">
                                Já possui uma conta? <a href="login.php">Faça seu login aqui.</a>
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php require_once "rodape.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>

</html>