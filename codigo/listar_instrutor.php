<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Instrutores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

    <div class="container my-5">

        <div class="mx-auto p-4 bg-white border rounded-3 shadow-sm" style="max-width: 800px;">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="m-0">Instrutores Cadastrados</h3>
                <a href="principal.php" class="btn btn-secondary">Voltar</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Especialidade</th>
                            <th>Telefone</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</body>

</html>