<?php

$conexao = mysqli_connect('localhost', 'root', '','pw3_loja');
mysqli_set_charset($conexao,'UTF8');

if(!$conexao){
    echo "erro na conexão com o banco de dados";
}
?>