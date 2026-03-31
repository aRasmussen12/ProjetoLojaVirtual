<?php
require('conecta.php');

$login   = $_POST['login'];
$senha   = $_POST['senha'];
$senha2  = $_POST['senha2'];
$nome    = $_POST['nome'];
$celular = $_POST['celular'];
$email   = $_POST['email'];

// 1. Verifica se as senhas conferem
if($senha != $senha2) {
    echo 'senhas não conferem';
    exit;
}

// 2. Corrigida a query de busca (estava faltando "login =")
$buscar = "SELECT login FROM login WHERE login = '$login'";
$resultado = mysqli_query($conexao, $buscar);

// Verifica se o login já existe
while($registro = mysqli_fetch_array($resultado)) {
    if($login == $registro["login"]) {  
        echo "
        <script> 
            window.alert('Login já cadastrado');
            window.location.href='cadastro.html';
        </script>
        ";
        exit;
    }
}

// 3. Gravação no banco
$gravando = "INSERT INTO login (login, senha, nome, email, celular, tipo) 
             VALUES ('$login', '$senha', '$nome', '$email', '$celular', '1')";

$resultado_insert = mysqli_query($conexao, $gravando);

// 4. Correção da lógica de exibição (estava invertida)
if($resultado_insert) {
    // Se $resultado_insert for true, gravou com sucesso
    echo "<script>window.alert('login cadastrado com sucesso')
    window.location.href='menu.html';
    </script>";
    
}
else {
    // Se for false, houve erro
    echo "<script>window.alert('Erro na gravação do registro: " . mysqli_error($conexao) . "')</script>";
}
?>