<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

    <div class="container my-5">

        <div class="mx-auto p-4 bg-white border rounded-3 shadow-sm" style="max-width: 950px;">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="m-0">Usuários Cadastrados</h3>
                <a href="principal.php" class="btn btn-secondary">Voltar</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Foto</th>
                            <th>Tipo do Plano</th>
                            <th>Excluir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require_once "conexao.php";

                        $sql = "SELECT usuario.*, plano.nome AS nomeplano
                                FROM usuario
                                INNER JOIN plano
                                ON usuario.idplano = plano.idplano";

                        $resultados = mysqli_query($conexao, $sql);

                        while ($linha = mysqli_fetch_array($resultados)) {
                            $idusuario = $linha['idusuario'];
                            $nome = $linha['nome'];
                            $email = $linha['email'];
                            $telefone = $linha['telefone'];
                            $foto = $linha['foto'];
                            $nomeplano = $linha['nomeplano'];

                            echo "<tr>";
                            echo "<td>$idusuario</td>";
                            echo "<td>$nome</td>";
                            echo "<td>$email</td>";
                            echo "<td>$telefone</td>";
                            echo "<td><img src='fotos_user/$foto' width='50' height='50' class='rounded-circle object-fit-cover'></td>";
                            echo "<td>$nomeplano</td>";
                            echo "<td>
                                    <a href='excluir_usuario.php?id=$idusuario' class='btn btn-outline-danger btn-sm' onclick=\"return confirm('Tem certeza que deseja excluir este usuário?');\">
                                        <img src='foto/lixo.png' width='22' alt='Excluir'>
                                    </a>
                                  </td>";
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