<?php


require_once "conexao.php";

$valor = "";

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
}

echo "<h2>Pesquisa de Usuários</h2>";

echo "<form action='pesquisar_usuario.php' method='GET'>";

echo "Nome ou e-mail:<br>";
echo "<input type='text' name='valor' value='" . htmlspecialchars($valor) . "'>";

echo "<br><br>";
echo "<input type='submit' value='Pesquisar'>";
echo "<br><br>";

echo "<a href='principal.php'>Voltar...</a>";

echo "</form>";

if (isset($_GET['valor'])) {

    if ($valor != "") {

        $valor = "%" . $valor . "%";

        $sql = "SELECT * FROM usuario WHERE nome LIKE ? OR email LIKE ?";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param($comando, "ss", $valor, $valor);

        mysqli_stmt_execute($comando);

        $usuarios = mysqli_stmt_get_result($comando);

        if (mysqli_num_rows($usuarios) > 0) {

        while ($usuario = mysqli_fetch_array($usuarios)) {

            echo "<p>Nome: " . htmlspecialchars($usuario['nome']) . "</p>";
            echo "<p>E-mail: " . htmlspecialchars($usuario['email']) . "</p>";
            echo "<p>Telefone: " . htmlspecialchars($usuario['telefone']) . "</p>";

            echo "<hr>";

            }

        } else {

            echo "<p>Nenhum usuário encontrado.</p>";

        }

        mysqli_stmt_close($comando);

    } else {

        echo "<p>Digite algo para pesquisar.</p>";

    }
}

mysqli_close($conexao);

?>
