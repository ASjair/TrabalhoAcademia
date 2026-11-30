```php
<?php
require_once "conexao.php";

$idplano = $_POST['idplano'];
$idesportes = $_POST['idesporte'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$telefone = $_POST['telefone'];

$nova_senha = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "fotos_user/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);


$sql = "INSERT INTO usuario (idplano, nome, email, senha, telefone, foto)
VALUES (?, ?, ?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "isssss", $idplano, $nome, $email, $nova_senha, $telefone, $novo_nome);

mysqli_stmt_execute($comando);


$idusuario = mysqli_insert_id($conexao);


$sql = "INSERT INTO usuario_esporte (idusuario, idesporte) VALUES (?, ?)";

$comando_esporte = mysqli_prepare($conexao, $sql);

foreach ($esportes as $idesporte) {

    mysqli_stmt_bind_param(
        $comando_esporte,
        "ii",
        $idusuario,
        $idesporte
    );

    mysqli_stmt_execute($comando_esporte);
}

mysqli_stmt_close($comando);
mysqli_stmt_close($comando_esporte);

mysqli_close($conexao);

header("Location: fazer_login.php");
exit;
?>
```