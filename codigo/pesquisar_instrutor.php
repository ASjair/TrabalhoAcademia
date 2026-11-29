<?php

require_once "conexao.php";

$valor = "";

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
}

echo "<h2>Pesquisa de Instrutores</h2>";

echo "<form action='pesquisar_instrutor.php' method='GET'>";

echo "Nome ou especialidade:<br>";
echo "<input type='text' name='valor' value='" . htmlspecialchars($valor) . "'>";

echo "<br><br>";
echo "<input type='submit' value='Pesquisar'>";
echo "<br><br>";

echo "<a href='principal.php'>Voltar...</a>";

echo "</form>";

if (isset($_GET['valor'])) {

    if ($valor != "") {

        $valor = "%" . $valor . "%";

        $sql = "SELECT * FROM instrutor WHERE nome LIKE ? OR especialidade LIKE ?";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param($comando, "ss", $valor, $valor);

        mysqli_stmt_execute($comando);

        $instrutores = mysqli_stmt_get_result($comando);

    if (mysqli_num_rows($instrutores) > 0) {

        while ($instrutor = mysqli_fetch_array($instrutores)) {

        echo "<p>Nome: " . htmlspecialchars($instrutor['nome']) . "</p>";
        echo "<p>Especialidade: " . htmlspecialchars($instrutor['especialidade']) . "</p>";
        echo "<p>Telefone: " . htmlspecialchars($instrutor['telefone']) . "</p>";
        echo "<hr>";

            }

        } else {

        echo "<p>Nenhum instrutor encontrado.</p>";

        }

        mysqli_stmt_close($comando);

    } else {

        echo "<p>Digite algo para pesquisar.</p>";

    }
}

mysqli_close($conexao);

?>
