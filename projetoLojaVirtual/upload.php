<?php
if (isset($_FILES["arquivo"])) {

    // 1. Corrigido: O caminho da pasta deve ser relativo ao servidor ou absoluto no sistema
    $pastaDestino = "imagens_0306/"; 
    $nomeArquivo = basename($_FILES["arquivo"]["name"]);
    $arquivoDestino = $pastaDestino . $nomeArquivo;

    // 2. Corrigido: pathinfo_EXTENSION estava escrito errado (o correto é PATHINFO_EXTENSION)
    $tipoArquivo = strtolower(pathinfo($arquivoDestino, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["arquivo"]["tmp_name"]);

    if ($check) {
        if ($_FILES["arquivo"]["size"] > 500000) {
            echo "Arquivo muito grande, tente novamente (máx 500kb).";
        } 
        elseif ($tipoArquivo != "jpg" && $tipoArquivo != "png" && $tipoArquivo != "jpeg" && $tipoArquivo != "gif") {
            echo "Somente arquivos jpg, png, jpeg ou gif são permitidos.";
        } 
        else {
            // Tenta mover o arquivo para a pasta de destino
            if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $arquivoDestino)) {
                
                require "conecta.php";

                // 3. Segurança: Proteção contra SQL Injection usando mysqli_real_escape_string
                $produto   = mysqli_real_escape_string($conexao, $_POST['produto']);
                $data      = mysqli_real_escape_string($conexao, $_POST['data']);
                $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
                $preco     = mysqli_real_escape_string($conexao, $_POST['preco']);
                $nomeImagem = mysqli_real_escape_string($conexao, $nomeArquivo);

                // 4. Corrigido: Aspas simples faltando no VALUES do SQL
                $gravar = "INSERT INTO produto (nome, descricao, imagem, preco, data_cadastro) 
                           VALUES ('$produto', '$descricao', '$nomeImagem', '$preco', '$data')";
                
                $resultado = mysqli_query($conexao, $gravar);

                if (!$resultado) {
                    echo "<script>alert('Problemas ao salvar os registros: " . mysqli_error($conexao) . "');</script>";
                } else {
                    echo "<p>Produto: <strong>$produto</strong> - cadastrado com sucesso!</p>";
                }

            } else {
                echo "Desculpe, houve um erro ao mover o arquivo para a pasta de destino. Verifique as permissões da pasta.";
            }
        }
    } else {
        echo "Desculpe, o arquivo não é uma imagem válida.";
    }
}
?>