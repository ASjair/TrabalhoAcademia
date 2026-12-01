<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>

<body class="bg-light">

    <div class="container my-5">
        
        <form action="save_usuario.php" method="POST" enctype="multipart/form-data" 
              class="mx-auto p-4 bg-white border rounded-3 shadow-sm" 
              style="max-width: 500px;">

            <h3 class="text-center mb-4">Cadastro de Usuário</h3>

            <div class="mb-3">
                <label class="form-label fw-bold">Seu Nome:</label>
                <input type="text" class="form-control" name="nome" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Seu Email:</label>
                <input type="email" class="form-control" name="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Sua Senha:</label>
                <input type="password" class="form-control" name="senha" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Seu Telefone:</label>
                <input type="tel" class="form-control" name="telefone">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Sua Foto:</label>
                <input type="file" class="form-control" name="foto">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold d-block">Seu Plano:</label>
                <?php
                require_once "conexao.php";

                $sql = "SELECT idplano, nome, valor FROM plano";
                $comando = mysqli_prepare($conexao, $sql);
                mysqli_stmt_execute($comando);
                $resultados = mysqli_stmt_get_result($comando);

                while ($linha = mysqli_fetch_array($resultados)) {
                    $idplano = $linha['idplano'];
                    $nome = $linha['nome'];
                    $valor = number_format($linha['valor'], 2, ',', '.');

                    echo "<div class='form-check'>";
                    echo "<label class='form-check-label'>";
                    echo "<input class='form-check-input' type='checkbox' name='idplano' value='$idplano'> $nome - R$ $valor";
                    echo "</label>";
                    echo "</div>";
                }

                mysqli_stmt_close($comando);
                ?>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold d-block">Selecione seu Esporte:</label>
                <?php
                $sql = "SELECT idesporte, nome FROM esporte";
                $comando = mysqli_prepare($conexao, $sql);
                mysqli_stmt_execute($comando);
                $resultados = mysqli_stmt_get_result($comando);

                while ($linha = mysqli_fetch_array($resultados)) {
                    $idesporte = $linha['idesporte'];
                    $nome = $linha['nome'];

                    echo "<div class='form-check'>";
                    echo "<label class='form-check-label'>";
                    echo "<input class='form-check-input' type='checkbox' name='idesporte[]' value='$idesporte'> $nome";
                    echo "</label>";
                    echo "</div>";
                }

                mysqli_stmt_close($comando);
                ?>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Salvar/Cadastrar</button>
            
        </form>
    </div>

</body>
</html>