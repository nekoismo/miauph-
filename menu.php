<?php
$paginaAtual = basename($_SERVER["PHP_SELF"]);
?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand" href="index.html">Miauphé</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuMiauphe" aria-controls="menuMiauphe" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuMiauphe">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link<?php if ($paginaAtual === 'cardapio.php') echo ' active'; ?>" <?php if ($paginaAtual === 'cardapio.php') echo 'aria-current="page"'; ?> href="cardapio.php">Cardápio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php if ($paginaAtual === 'novoProduto.php') echo ' active'; ?>" <?php if ($paginaAtual === 'novoProduto.php') echo 'aria-current="page"'; ?> href="novoProduto.php">Novo produto</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text">
                    Olá, <?php echo htmlspecialchars($_SESSION["nomeUsuario"] ?? ""); ?>
                </span>
                <a class="btn btn-outline-danger btn-sm" href="logout.php">Sair</a>
            </div>
        </div>
    </div>
</nav>