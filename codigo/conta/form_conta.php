<?php
require_once "verifica_sessao.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/cssindex.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>

<body>
    <form action="salvar_conta.php" method="post">
        <h2>Cadastrar Nova Conta</h2>

        <div class="login">
            <br>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nome da conta:</label>
                <input name="nome" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text"></div>
            </div>
        </div>


        <div class="login">

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Número da conta:</label>
                <input name="numero_conta" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text"></div>
            </div>
        </div>

        <div class="login">

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Agência</label>
                <input name="agencia" type="text   " class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text"></div>
            </div>
        </div>

        <div class="login">

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Saldo</label>
                <input name="saldo" type="decimal" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text"></div>
            </div>
        </div>



        <div class="login">
            Interesses:
            <div class="form-field">
                <input type="checkbox" id="checkLabel" name="interesse[]" class="check" />
                <label for="checkLabel">Conta corrente</label>
            </div>

            <div class="form-field">
                <input type="checkbox" id="checkLabel" name="interesse[]" class="check" />
                <label for="checkLabel">Conta Poupança</label>
            </div>

            <div class="form-field">
                <input type="checkbox" id="checkLabel" name="interesse[]" class="check" />
                <label for="checkLabel">Conta de investimento</label>
            </div>

            <div class="form-field">
                <input type="checkbox" id="checkLabel" name="interesse[]" class="check" />
                <label for="checkLabel">Conta Salário</label>
            </div>

        </div>

        <div class="login">

            <div class="submit">
                <button type="submit" class="btn-solid theme-primary">Enviar</button>
            </div>
            <!-- 


        Interesses: <br>
        <input type="checkbox" name="interesse[]" value="corrente">Conta Corrente <br> <br>
        <input type="checkbox" name="interesse[]" value="poupanca">Conta Poupança <br> <br>
        <input type="checkbox" name="interesse[]" value="investimento">Conta Investimento <br> <br>
        <input type="checkbox" name="interesse[]" value="salario">Conta Salário <br> <br>
        <input type="checkbox" name="interesse[]" value="universitaria">Conta Universitária <br> <br>

        Número da Conta: <br>
        <input type="text" name="numero_conta"> <br><br>

        Agência: <br>
        <input type="text" name="agencia"> <br><br>

        Saldo: <br>
        <input type="decimal" name="saldo"> <br><br> -->

            <!-- <input type="submit" value="Criar Conta"> -->
    </form>

</body>

</html>