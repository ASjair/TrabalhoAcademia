<?php
require_once "verificar_sessao.php"; 
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

    <div class="container my-5">

        <div class="mx-auto p-4 bg-white border rounded-3 shadow-sm" style="max-width: 450px;">

            <h3 class="text-center mb-4">Menu Principal</h3>

            <div class="d-grid gap-3">
                <a href="pesquisar_usuario.php" class="btn btn-outline-primary py-2 fw-semibold">Pesquisar Usuários</a>
                <a href="pesquisar_instrutor.php" class="btn btn-outline-primary py-2 fw-semibold">Pesquisar Instrutores</a>
                <a href="update_cadastro.php" class="btn btn-outline-primary py-2 fw-semibold">Editar seu Cadastro</a>
                <a href="listar_usuario.php" class="btn btn-outline-primary py-2 fw-semibold">Lista de Usuários</a>
                <a href="listar_instrutor.php" class="btn btn-outline-primary py-2 fw-semibold">Lista de Instrutores</a>
                
                <hr class="my-1">
                
                <a href="sair.php" class="btn btn-danger py-2 fw-bold">Sair</a>
            </div>

        </div>

    </div>

</body>

</html>