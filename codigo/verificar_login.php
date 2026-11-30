<?php
session_start();
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        header("Location: fazer_login.php?erro=login");
        exit();
    }


    $sql = "SELECT * FROM usuario WHERE email = ?";

    $comando = mysqli_prepare($conexao, $sql);

    if (!$comando) {
        die("Erro ao preparar consulta: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($comando, "s", $email);
    mysqli_stmt_execute($comando);

    $resultado = mysqli_stmt_get_result($comando);

    if ($linha = mysqli_fetch_assoc($resultado)) {


        if (password_verify($senha, $linha['senha'])) {


            session_regenerate_id(true);


            $_SESSION['idusuario'] = $linha['idusuario'];
            $_SESSION['nome'] = $linha['nome'];
            $_SESSION['email'] = $linha['email'];
            $_SESSION['foto'] = $linha['foto'];

            mysqli_stmt_close($comando);


            header("Location: principal.php");
            exit();

        } else {

            mysqli_stmt_close($comando);

            header("Location: fazer_login.php?erro=login");
            exit();
        }

    } else {

        mysqli_stmt_close($comando);

        header("Location: fazer_login.php?erro=login");
        exit();
    }

} else {

    header("Location: fazer_login.php");
    exit();
}
?>