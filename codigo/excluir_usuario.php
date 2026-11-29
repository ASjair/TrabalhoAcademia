<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_GET['idusuario'] ?? null;

if (!$idusuario || !is_numeric($idusuario)) {
    header("Location: listar_usuario.php");
    exit;
}

$sql = "DELETE FROM usuario WHERE idusuario = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idusuario);

if (mysqli_stmt_execute($comando)) {
    header("Location: listar_usuario.php");
    exit;
} else {
    echo "Erro ao excluir usuário: " . mysqli_error($conexao);
}

mysqli_stmt_close($comando);
mysqli_close($conexao);
?>