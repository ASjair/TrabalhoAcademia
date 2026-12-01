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
mysqli_stmt_close($comando); // <-- Fechando a primeira consulta
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cadastro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

    <div class="container my-5">

        <form action="salvar_update_cadastro.php" method="POST" enctype="multipart/form-data"
              class="mx-auto p-4 bg-white border rounded-3 shadow-sm"
              style="max-width: 500px;">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="m-0">Editar Cadastro</h3>
                <a href="principal.php" class="btn btn-secondary">Início</a>
            </div>

            <input type="hidden" name="idusuario" value="<?php echo $usuario['idusuario']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Nome:</label>
                <input type="text" class="form-control" name="nome"
                       value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">E-mail:</label>
                <input type="email" class="form-control" name="email"
                       value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Telefone:</label>
                <input type="tel" class="form-control" name="telefone"
                       value="<?php echo htmlspecialchars($usuario['telefone']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold d-block">Foto atual:</label>
                <img src="fotos_user/<?php echo htmlspecialchars($usuario['foto']); ?>" 
                     width="100" height="100" 
                     class="rounded-circle object-fit-cover border">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nova foto:</label>
                <input type="file" class="form-control" name="foto">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Plano atual:</label>
                <select name="idplano" class="form-select">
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
                    mysqli_stmt_close($comando); // <-- Fechando a consulta de planos
                    ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold d-block">Esportes:</label>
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
                mysqli_stmt_close($comando); // <-- Fechando a consulta dos esportes do usuário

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

                    echo "<div class='form-check'>";
                    echo "<label class='form-check-label'>";
                    echo "<input class='form-check-input' type='checkbox' name='idesporte[]' value='$idesporte' $marcado> $nome_esporte";
                    echo "</label>";
                    echo "</div>";
                }
                mysqli_stmt_close($comando); // <-- Fechando a consulta de esportes
                ?>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Salvar alterações</button>

        </form>

    </div>

</body>
</html>