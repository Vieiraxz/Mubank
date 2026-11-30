<?php
require_once "verifica_sessao.php";


if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuários</title>

    <link rel="stylesheet" href="css/cssindex.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>

<body>
    <h2>Pesquisa de Usuários</h2>

    <form action="pesquisar_user.php">
        <div class="login">
            <div class="form-field">
                <label for="exampleInputEmail1" class="form-label">Nome ou email:</label>
                <input name="valor" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?php echo $valor ?>">
            </div>

            <div class="submit">
                <button type="submit" class="btn-solid theme-primary">Pesquisar</button>
            </div>
        </div>

    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = $_GET['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            // SELECT * FROM usuario WHERE nome LIKE "%z%" OR apelido LIKE "%z%";
            $sql = "SELECT * FROM usuario WHERE nome LIKE ? OR email LIKE ?";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "ss", $valor, $valor);

            mysqli_stmt_execute($comando);
            $usuarios = mysqli_stmt_get_result($comando);

            while ($usuario = mysqli_fetch_array($usuarios)) {
    ?>
                <div class="pessoa2">
                    <p>Nome: <?php echo $usuario['nome']; ?></p>
                    <p>Email: <?php echo $usuario['email']; ?></p>
                </div>
            <?php
            }
        } else {
            ?>
            <p>Digite algo para pesquisar</p>
        <?php
        }
    } else {
        $valor = "";
        ?>
        <p>Digite algo para pesquisar</p>
    <?php
    }
    ?>
    <br>
        <a href="principal.php">Voltar...</a>
</body>

</html>