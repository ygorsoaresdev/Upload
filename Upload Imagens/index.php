<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Cadastro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section>
        <a href="produtos.php" class="sombra">Ver todos os Produtos</a>
        <form action="" method = "post" enctype = "multipart-data">
            <h1>ENVIO DE IMAGENS</h1>

            <label for="nome">Nome do Produto</label>       
            <input type="text" name = "nome" class = "sombra">

            <label for="des">Descrição</label>
            <textarea name = "desc" class = "sombra"></textarea>

            <input type="file" name = "foto[]" multiple class = "sombra meuInput">
            <input type="submit" id = "botao">
        </form>
    </section>
    
</body>
<?php

if( isset($_POST['nome']) && !empty($_POST['nome']) ){
    $nome = addSlashes($_POST['nome']);
    $descricao = addSlashes($_POST['desc']);
    $fotos = array();

    if( isset($_FILES['fotos'])){
        $tipoArquivo = "";

        for($i = 0; $i < count( $_FILES['foto']['nome'] );$i++ ){
            $tipoArquivo = substr($_FILES['foto']['type'][$i], 6);
            echo $tipoArquivo;"<br>"

        }
    }
}









?>
</html>