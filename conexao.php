<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "cafeteria";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");
?>