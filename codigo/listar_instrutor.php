<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Listar Instrutores</title>
</head>
<body>

    <table>
        <tr>
            <td>id</td>
            <td>nome</td>
            <td>especialidade</td>
            <td>telefone</td>
        </tr>

        <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM instrutor";

        $resultados = mysqli_query($conexao, $sql);

        while ($linha = mysqli_fetch_array($resultados)) {

            $idinstrutor = $linha['idinstrutor'];
            $nome = $linha['nome'];
            $especialidade = $linha['especialidade'];
            $telefone = $linha['telefone'];

            echo "<tr>";
            echo "<td>$idinstrutor</td>";
            echo "<td>$nome</td>";
            echo "<td>$especialidade</td>";
            echo "<td>$telefone</td>";
            echo "</tr>";
        }
        ?>

    </table>

    <a href="principal.php">Voltar</a>

</body>
</html>
