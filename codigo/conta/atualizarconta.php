<?php
require_once "verifica_sessao.php";
require_once "../conexao.php";
$nome = $_POST['nome'];
$idconta = $_SESSION['idconta'];

$sql = "UPDATE conta SET nome = ? WHERE idconta = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "si", $nome, $idconta);
mysqli_stmt_execute($comando);



header("Location: ../principal.php");

?>