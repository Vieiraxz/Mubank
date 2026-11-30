<?php
require_once "verifica_sessao.php";
require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/cssindex.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>
</head>

<body>
    <div class="pagina">
        <div class="fotome">
            <div class="foto">
                <?php
                $idusuario = $_SESSION['idusuario'];
                $sql = "SELECT foto FROM usuario WHERE idusuario = ?";
                $comando = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($comando, "i", $idusuario);
                mysqli_stmt_execute($comando);
                $resultado = mysqli_stmt_get_result($comando);
                $linha = mysqli_fetch_array($resultado);
                $foto = $linha['foto'];
                echo "<img id='fotouser' src='fotos_user/$foto'>";
                ?>
            </div>
            <div class="nomeprin">
                <H2 class="nome">Olá, <?php echo $_SESSION['nome']; ?>!</H2><br><br>
            </div>
        </div>
        <div class="saldo">
            <form action="principal.php" method="get">
                <div class="form-field">
                    <label for="exampleFormControlSelect2" class="form-label">Conta:</label>
                    <select name="idconta" class="form-control" id="exampleFormControlSelect2 ">
                        <?php


                        $sql = "SELECT * FROM conta where idusuario = ?";

                        $comando = mysqli_prepare($conexao, $sql);
                        mysqli_stmt_bind_param($comando, "i", $idusuario);
                        mysqli_stmt_execute($comando);
                        $contas = mysqli_stmt_get_result($comando);

                        while ($conta = mysqli_fetch_array($contas)) {
                            $idconta = $conta['idconta'];
                            $nome = $conta['nome'];
                            $numero_conta = $conta['numero_conta'];
                            echo "<option value='$idconta'>$nome - $numero_conta</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-auto" id="#selecionar">
                    <button type="submit" class="btn-solid theme-primary mb-3" id="selecionar">Selecionar</button>
                </div>

            </form>


            <h3>Saldo: <?php

                        if (isset($_GET['idconta'])) {
                            $idconta = $_GET['idconta'];
                            $_SESSION['idconta'] = $idconta;


                            $sql = "SELECT saldo FROM conta WHERE idconta = ?";

                            $comando = mysqli_prepare($conexao, $sql);

                            mysqli_stmt_bind_param($comando, "i", $idconta);

                            mysqli_stmt_execute($comando);

                            $resultado = mysqli_stmt_get_result($comando);

                            $linha = mysqli_fetch_array($resultado);
                            echo "R$" . $linha['saldo'];
                        } else {
                            $idconta = 0;
                            $_SESSION['idconta'] = $idconta;

                            echo "Selecione uma conta para ver o saldo.";
                        }
                        ?>
            </h3> <br><br>

            <a class="botao2" href="conta/form_conta.php">Criar Conta</a>
            <?php
            echo "<a class='botao2' href='fazer_transfer.php?id=" . $idconta . "'>Fazer Pagamento</a>";
            ?>
            <?php
            echo "<a class='botao2' href='historico/historico.php?id=" . $idconta . "'>Histórico de Transação</a>";
            ?>
            <a class="botao2" href="pesquisar_user.php">Pesquisar Usuários</a>

            <a class="botao2" href="/editardados/editardados.php">Editar seus dados</a>

            <a class="botao2" href='conta/editarconta.php?id=" . $idconta ."' >Editar sua conta</a>

            <a class="botao2" href="limparsession.php">Limpar a sessao</a>
        </div>
    </div>
</body>

</html>