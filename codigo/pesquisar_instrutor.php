<?php
require_once "conexao.php";

$valor = "";
if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisa de Instrutores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

    <div class="container my-5">

        <div class="mx-auto p-4 bg-white border rounded-3 shadow-sm" style="max-width: 600px;">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="m-0">Pesquisa de Instrutores</h3>
                <a href="principal.php" class="btn btn-secondary">Voltar</a>
            </div>

            <form action="pesquisar_instrutor.php" method="GET" class="mb-4">
                <label class="form-label fw-bold">Nome ou especialidade:</label>
                <div class="input-group">
                    <input type="text" name="valor" class="form-control" placeholder="Ex: Musculação, João..." value="<?php echo htmlspecialchars($valor); ?>">
                    <button type="submit" class="btn btn-primary fw-bold">Pesquisar</button>
                </div>
            </form>

            <?php
            if (isset($_GET['valor'])) {
                if ($valor != "") {
                    $busca = "%" . $valor . "%";

                    $sql = "SELECT * FROM instrutor WHERE nome LIKE ? OR especialidade LIKE ?";
                    $comando = mysqli_prepare($conexao, $sql);
                    mysqli_stmt_bind_param($comando, "ss", $busca, $busca);
                    mysqli_stmt_execute($comando);
                    $instrutores = mysqli_stmt_get_result($comando);

                    if (mysqli_num_rows($instrutores) > 0) {
                        echo "<div class='list-group'>";
                        while ($instrutor = mysqli_fetch_array($instrutores)) {
                            echo "<div class='list-group-item'>";
                            echo "<p class='mb-1'><strong>Nome:</strong> " . htmlspecialchars($instrutor['nome']) . "</p>";
                            echo "<p class='mb-1'><strong>Especialidade:</strong> " . htmlspecialchars($instrutor['especialidade']) . "</p>";
                            echo "<p class='mb-0'><strong>Telefone:</strong> " . htmlspecialchars($instrutor['telefone']) . "</p>";
                            echo "</div>";
                        }
                        echo "</div>";
                    } else {
                        echo "<div class='alert alert-warning mb-0'>Nenhum instrutor encontrado.</div>";
                    }

                    mysqli_stmt_close($comando);
                } else {
                    echo "<div class='alert alert-info mb-0'>Digite algo para pesquisar.</div>";
                }
            }

            mysqli_close($conexao);
            ?>

        </div>

    </div>

</body>

</html>