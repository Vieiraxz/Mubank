<?php
require_once "verifica_sessao.php";
require_once("../conexao.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Conta</title>
    <link rel="stylesheet" href="../css/cssindex.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>

<body>
    <h1>Edite os dados da sua conta bancaria</h1>
    <?php

    if (!isset($_SESSION['idconta'])) {
        echo "<h2>Selecione ou crie uma conta na página principal!</h2>";
        echo "<a href='../principal.php'>Voltar</a>";
    } else {

        if ($_SESSION['idconta'] == 0) {
            echo "<h2>Selecione ou crie uma conta na página principal!</h2>";
            echo "<a href='../principal.php'>Voltar</a>";
        } else {
    ?>
            <form action="atualizarconta.php" method="POST">

                <?php
                require_once '../conexao.php';
                $idconta = $_SESSION['idconta'];

                $sql = "SELECT * FROM conta WHERE idconta = ?";
                $comando = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($comando, "i", $idconta);
                mysqli_stmt_execute($comando);
                $resultado = mysqli_stmt_get_result($comando);


                while ($linha = mysqli_fetch_array($resultado)) {
                    $nome = $linha['nome'];
                ?>


                    <div class="login">
                        <div class="form-field">
                            <label for="exampleInputEmail1" class="form-label">Nome:</label>
                            <input name="nome" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?php echo $nome; ?>">
                        </div>


                        <div class="submit">
                            <button type="submit" class="btn-solid theme-primary">Enviar</button>
                        </div>
                    </div>
                    <!-- 
                    Nome: 
                    <input type="text" name="nome" value="<?php echo $nome; ?>"><br><br>
                    <input type="submit" value="Atualizar"> -->
        <?php
                }
            }
        }
        ?>

            </form>

</body>

</html>