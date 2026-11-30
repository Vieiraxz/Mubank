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
    <title>Document</title>
    <link rel="stylesheet" href="./css/cssindex.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>

<body>
    <?php
    if (isset($_SESSION['idconta'])) {
        if ($_SESSION['idconta'] == 0) {
            echo "<h2>Selecione ou crie uma conta na página principal!</h2>";
            echo "<a href='principal.php'>Voltar</a>";
        } else {
            $idconta = $_SESSION['idconta'];
    ?>
            <h3>Pesquise o usuário que deseja transferir o dinheiro, </h3>
            <h3>você pode pesquisar pelo nome ou pelo número da conta.</h3>
            <form action="fazer_transfer.php?id=<?php echo $idconta; ?>" method="get">

                <div class="login">
                    <div class="form-field">
                        <label for="examplenputEmail1" class="form-label">Nome ou conta:</label>
                        <input name="valor" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?php echo $valor; ?>">
                    </div>


                    <div class="submit">
                        <button type="submit" class="btn-solid theme-primary">Pesquisar</button>
                    </div>
                </div>
            </form>

            <!-- 
                Nome ou conta: <br>
                <input type="text" name="valor" value="<?php //echo $valor; 
                                                        ?>">
                <br><br>
                <input type="submit" value="Pesquisar">

                <br><br>
            -->

            <?php
            if (isset($_GET['valor'])) {
                if ($_GET['valor'] != "") {
                    $valor = $_GET['valor'];
                    $valor = "%" . $valor . "%";

                    require_once "conexao.php";

                    // SELECT * FROM usuario WHERE nome LIKE "%z%" OR apelido LIKE "%z%";
                    $sql = "SELECT * FROM conta WHERE nome LIKE ? OR numero_conta LIKE ?";
                    $comando = mysqli_prepare($conexao, $sql);

                    mysqli_stmt_bind_param($comando, "ss", $valor, $valor);

                    mysqli_stmt_execute($comando);
                    $conta = mysqli_stmt_get_result($comando);

                    while ($usuario = mysqli_fetch_array($conta)) {
                        if ($usuario['idconta'] != $_SESSION['idconta']) {
            ?>




                            <form action="salvar_tranfer.php" method="post">
                                <div class="pessoa">
                                    <p>Nome: <?php echo $usuario['nome']; ?></p>
                                    <p>Número da Conta: <?php echo $usuario['numero_conta']; ?></p>
                                    <input type="radio" name="idconta" value="<?php echo $usuario['idconta']; ?>"> Selecionar
                                </div>
                        <?php
                        }
                    }
                } else {
                        ?>

                        <p>Digite algo para pesquisar</p>
                <?php
                }
            }


                ?>

                <div class="login">
                    <div class="form-field">
                        <label for="exampleInputEmail1" class="form-label">Valor que deseja transferir:</label>
                        <input name="valor" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="00.00">
                    </div>


                    <div class="form-field">
                        <label for="exampleInputEmail1" class="form-label">Tipo de transferência:</label>
                        <input name="tipo" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>

                    <div class="form-field">
                        <label for="exampleInputEmail1" class="form-label">Descrição:</label>
                        <input name="descricao" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>


                    <div class="submit">
                        <button type="submit" class="btn-solid theme-primary">Transferir</button>
                    </div>
                </div>

                <!-- 
                    <br>
                    Valor que deseja transferir: <br>
                    <input type="text" name="valor" value="00.00">
                    <br><br>
                    Tipo de transferência: <br>
                    <input type="text" name="tipo"> <br>

                    Descrição: <br>
                    <input type="text" name="descricao"> <br><br>


                    <input type="submit" value="Transferir"> -->
                            </form>
                    <?php }
            } ?>

</body>

</html>