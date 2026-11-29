<?php

require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$idplano = $_POST['idplano'];

$sql = "UPDATE usuario SET nome = ?, email = ?, telefone = ?, idplano = ? WHERE idusuario = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssii", $nome, $email, $telefone, $idplano, $idusuario);

mysqli_stmt_execute($comando);

if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "fotos_user/" . $novo_nome;

    if (move_uploaded_file($caminho_temporario, $caminho_destino)) {

        $sql = "UPDATE usuario SET foto = ? WHERE idusuario = ?";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param($comando, "si", $novo_nome, $idusuario);

        mysqli_stmt_execute($comando);
    }
}

header("Location: principal.php");
exit;

?>
