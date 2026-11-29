<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fazer Login</title>
</head>
<body>

<?php
session_start();

if (isset($_SESSION['idusuario'])) {
    header("Location: index.php");
    exit;
}
?>
   
    <h1>Academia</h1>
    <h2>Login do usuário</h2>

    <form action="fazer_login.php" method="POST">

        Email:<br>
        <input type="email" name="email"><br>

        

        Senha:<br>
        <input type="password" name="senha"><br><br>


        <input type="submit" value="Logar"><br>

    </form>

    <a href="form_usuario">Não possui uma conta? Faça seu Cadastro.</a>

  header("Location: principal.php");

</body>
</html>
