<?php
require_once 'verifica_sessao.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Dados</title>
    <link rel="stylesheet" href="../css/cssindex.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>

<body>
    <h1>Editar Dados</h1>
    <form action="atualizardados.php" method="POST">

        <?php
        require_once '../conexao.php';
        $idusuario = $_SESSION['idusuario'];

        $sql = "SELECT * FROM usuario WHERE idusuario = ?";
        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($comando, "i", $idusuario);
        mysqli_stmt_execute($comando);
        $resultado = mysqli_stmt_get_result($comando);


        while ($linha = mysqli_fetch_array($resultado)) {
            $nome = $linha['nome'];
            $email = $linha['email'];
            $foto = $linha['foto'];
        ?>


                    <div class="login">
                        <div class="form-field">
                            <label for="exampleInputEmail1" class="form-label">Nome:</label>
                            <input name="nome" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?php echo $nome; ?>">
                        </div>

                        <div class="form-field">
                            <label for="exampleInputEmail1" class="form-label">Email:</label>
                            <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?php echo $email; ?>">
                        </div>

                        <div class="submit">
                            <button type="submit" class="btn-solid theme-primary">Enviar</button>
                        </div>
                    </div>

<!-- 
            Nome: <input type="text" name="nome" value="<?php// echo $nome; ?>"><br><br>
            Email: <input type="email" name="email" value="<?php //echo $email; ?>"><br><br>
            Foto: <input type="file" name="foto"> <br><br> 
            <input type="submit" value="Atualizar"> -->
        <?php
        }
        ?>

    </form>
</body>

</html>