<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idusuario = $_SESSION['idusuario'];

$sql = "SELECT * FROM usuario WHERE idusuario = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $idusuario);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$usuario = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Editar cadastro</h1>

    <form action="salvar_update_cadastro.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="idusuario" value="<?php echo $usuario['idusuario']; ?>">

        Nome:<br>
        <input type="text" name="nome"
        value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
        <br><br>

        E-mail:<br>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
        <br><br>

        Telefone:<br>
        <input type="text" name="telefone"
        value="<?php echo htmlspecialchars($usuario['telefone']); ?>" required>
        <br><br>

        Foto atual:<br>
        <img src="fotos_user/<?php echo htmlspecialchars($usuario['foto']); ?>" width="100">
        <br><br>

        Nova foto:<br>
        <input type="file" name="foto">
        <br><br>

        Plano atual:<br>

        <select name="idplano">

            <?php
            $sql = "SELECT * FROM plano";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);

            $planos = mysqli_stmt_get_result($comando);

            while ($plano = mysqli_fetch_array($planos)) {

                $plano_id = $plano['idplano'];
                $plano_nome = $plano['nome'];

                $selecionado = "";

                if ($plano_id == $usuario['idplano']) {
                    $selecionado = "selected";
                }

                echo "<option value='$plano_id' $selecionado>$plano_nome</option>";
            }
            ?>

        </select>

        <br><br>

        Esportes:<br>

        <?php
        $sql = "SELECT idesporte FROM usuario_esporte WHERE idusuario = ?";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($comando, "i", $idusuario);
        mysqli_stmt_execute($comando);

        $esportes_usuario = mysqli_stmt_get_result($comando);

        $esportes_marcados = [];

        while ($esporte_usuario = mysqli_fetch_array($esportes_usuario)) {
            $esportes_marcados[] = $esporte_usuario['idesporte'];
        }

        $sql = "SELECT idesporte, nome FROM esporte";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);

        $esportes = mysqli_stmt_get_result($comando);

        while ($esporte = mysqli_fetch_array($esportes)) {

            $idesporte = $esporte['idesporte'];
            $nome_esporte = $esporte['nome'];

            $marcado = "";

            if (in_array($idesporte, $esportes_marcados)) {
                $marcado = "checked";
            }

            echo "<label>";
            echo "<input type='checkbox' name='idesporte[]' value='$idesporte' $marcado> $nome_esporte";
            echo "</label><br>";
        }
        ?>

        <br>

        <input type="submit" value="Salvar alterações">

    </form>

    <a href="principal.php">Início</a>

</body>
</html>