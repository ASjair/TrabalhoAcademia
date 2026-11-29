<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idinstrutor = $_GET['idinstrutor'] ?? null;

if (!$idinstrutor || !is_numeric($idinstrutor)) {
    header("Location: listar_instrutor.php");
    exit;
}

$sql = "DELETE FROM usuario WHERE idinstrutor = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idinstrutor);

if (mysqli_stmt_execute($comando)) {
    header("Location: listar_usuario.php");
    exit;
} else {
    echo "Erro ao excluir usuário: " . mysqli_error($conexao);
}

mysqli_stmt_close($comando);
mysqli_close($conexao);
?>