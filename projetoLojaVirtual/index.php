<?php
session_start();

if(isset($_POST["entrar"])){
    require_once("conecta.php");
    
    $login = $_POST["login"];
    $senha = $_POST["senha"];

    
    $consulta = "SELECT * FROM login WHERE login = '$login' AND senha = '$senha'";
    $resultado = mysqli_query($conexao, $consulta);

    
    if(mysqli_num_rows($resultado) > 0) {
        $dados = mysqli_fetch_array($resultado);
        
       
        $_SESSION['login'] = $dados['login'];
        $_SESSION['nome'] = $dados['nome'];

        
        echo "<script>window.location.href='menu.html';</script>";
    } else {
        
        echo "<script>alert('Usuário ou senha inválidos!'); window.location.href='index.php';</script>";
    }
}
?>