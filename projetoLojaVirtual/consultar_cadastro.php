<?php

session_start();
require('conecta.php');


if (!isset($_SESSION['login'])) {
    echo "<script>alert('Acesso negado. Por favor, faça login.'); window.location.href='login.html';</script>";
    exit;
}

$usuario_logado = $_SESSION['login'];


$sql = "SELECT * FROM login WHERE login = '$usuario_logado'";
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_array($resultado);
?>